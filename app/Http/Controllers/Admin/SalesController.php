<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\OpportunityRequest;
use App\Models\{CrmActivity, Opportunity};
use App\Services\Admin\{Audit, Portfolio};
use App\Support\Dates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

final class SalesController
{
    public function index(Request $request, Portfolio $portfolio): View
    {
        $briefs = $request->routeIs('admin.briefs');
        $rows = $portfolio->opportunities($request,$briefs)
            ->when($request->boolean('due'),fn ($q) => $q->orderBy('follow_up_on'))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.sales', ['opportunities'=>$rows, 'briefs'=>$briefs, 'people'=>Portfolio::people()]);
    }

    public function show(Opportunity $opportunity): View
    {
        Gate::authorize('view',$opportunity);
        $opportunity->load(['customer.organization','assignee','brief','project']);
        $activities = $opportunity->activities()->with('actor')->latest('id')->paginate(20);

        return view('admin.opportunity', ['opportunity'=>$opportunity,'activities'=>$activities,'people'=>Portfolio::people(),'managers'=>Portfolio::people(true)]);
    }

    public function create(OpportunityRequest $request): RedirectResponse
    {
        $data = $request->values(['follow_up_on']);
        unset($data['loss_reason']);
        $deal = DB::transaction(function () use ($data,$request) {
            $deal = Opportunity::create($data + ['stage'=>'new']);
            $deal->activities()->create(['kind'=>'system','description'=>'فرصت جدید ثبت شد.','actor_id'=>$request->user()->id,'follow_up_on'=>$deal->follow_up_on]);
            Audit::record('ثبت فرصت', $deal);

            return $deal;
        });

        return redirect()->route('admin.opportunities.show',$deal)->with('success','فرصت ثبت شد.');
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity): RedirectResponse
    {
        Gate::authorize('update',$opportunity);
        $data = $request->values(['follow_up_on']);
        if ($data['stage'] === 'lost') {
            $data['follow_up_on'] = null;
        } else {
            $data['loss_reason'] = null;
        }
        DB::transaction(function () use ($data,$request,$opportunity) {
            $deal = Opportunity::lockForUpdate()->findOrFail($opportunity->id);
            Gate::authorize('update',$deal);
            if ($deal->stage === 'converted') {
                throw ValidationException::withMessages(['stage'=>'فرصت پیش‌تر به پروژه تبدیل شده است.']);
            }
            $previous = $deal->stage;
            $assignee = $deal->assignee_id;
            $deal->fill($data)->save();
            $text = $previous === $deal->stage ? 'بازنگری فرصت' :
                'تغییر مرحله از «'.Opportunity::STAGES[$previous].'» به «'.Opportunity::STAGES[$deal->stage].'»';
            if ($assignee !== $deal->assignee_id) {
                $text .= '، تغییر مسئول از '.($assignee ?? 'بدون مسئول').' به '.($deal->assignee_id ?? 'بدون مسئول');
            }
            $deal->activities()->create([
                'kind'=>'system','actor_id'=>$request->user()->id,'follow_up_on'=>$deal->follow_up_on,
                'description'=>$text.($deal->loss_reason ? '، دلیل عدم موفقیت: '.$deal->loss_reason : ''),
            ]);
            Audit::record('ویرایش فرصت',$deal,$text);
        });

        return back()->with('success','فرصت به‌روز شد.');
    }

    public function activity(Request $request, Opportunity $opportunity): RedirectResponse
    {
        Gate::authorize('update',$opportunity);
        $data = $request->validate([
            'kind'=>['required',Rule::in(array_keys(CrmActivity::TYPES))],
            'description'=>['required','string','max:4000'],
            'next'=>['nullable','required_if:kind,follow_up','string','max:16'],
        ]);
        try {
            $next = isset($data['next']) ? Dates::gregorian($data['next']) : null;
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['next'=>'تاریخ پیگیری معتبر نیست.']);
        }

        DB::transaction(function () use ($data,$next,$request,$opportunity) {
            $deal = Opportunity::lockForUpdate()->findOrFail($opportunity->id);
            Gate::authorize('update',$deal);
            if ($next && in_array($deal->stage,['lost','converted'],true)) {
                throw ValidationException::withMessages(['next'=>'فرصت بسته است. برای آن موعد جدید تعریف نکنید.']);
            }
            $deal->activities()->create([
                'kind'=>$data['kind'], 'description'=>$data['description'],'actor_id'=>$request->user()->id,'follow_up_on'=>$next,
            ]);
            if ($next) {
                $deal->update(['follow_up_on'=>$next]);
            }
            Audit::record('ثبت '.CrmActivity::TYPES[$data['kind']],$deal);
        });

        return back()->with('success','فعالیت ثبت شد.');
    }
}
