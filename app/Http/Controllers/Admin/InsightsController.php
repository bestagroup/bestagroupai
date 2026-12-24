<?php

namespace App\Http\Controllers\Admin;

use App\Models\{AuditEntry, Content, Customer, Opportunity, Project, ProjectTask};
use App\Services\Admin\{Audit, Portfolio};
use App\Support\Dates;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class InsightsController
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $info = [];
        if ($user->usesCrm()) {
            $customers = Customer::visibleTo($user);
            $info['customers'] = $customers->count();
            $daily = $customers->where('created_at','>=',today()->subDays(13))
                ->selectRaw('DATE(created_at) as day_key, count(*) as total')->groupBy('day_key')->pluck('total','day_key');
            $trend = [];
            for ($i = 13; $i >= 0; --$i) {
                $day = today()->subDays($i);
                $trend[Dates::fa($day)] = (int)($daily[$day->toDateString()] ?? 0);
            }
            $info['trend'] = $trend;
        }
        if ($user->seesSales()) {
            $sales = Opportunity::visibleTo($user);
            $info['new'] = (clone $sales)->whereNotNull('brief_id')->where('stage','new')->count();
            $info['stages'] = (clone $sales)->selectRaw('stage, count(*) as total')->groupBy('stage')->pluck('total','stage');
            $info['unassigned'] = (clone $sales)->whereNull('assignee_id')->whereNotIn('stage',['converted','lost'])->count();
            $due = $sales->due();
            $info['dueCount'] = (clone $due)->count();
            $info['due'] = $due->with('customer')->orderBy('follow_up_on')->limit(6)->get();
        }
        if ($user->seesProjects()) {
            $work = Project::visibleTo($user);
            $info['workTotals'] = (clone $work)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
            $info['work'] = $work->where('status','active')->withProgress()->orderBy('ends_on')->limit(6)->get();
            $info['tasksDue'] = ProjectTask::visibleTo($user)->where('status','!=','done')->where('due_on','<=',today()->toDateString())->count();
        }
        if ($user->can('cms')) {
            $info['content'] = Content::query()->selectRaw('kind, count(*) as total, sum(case when status = ? and (published_at is null or published_at <= ?) then 1 else 0 end) as online',['published',now()])
                ->groupBy('kind')->orderBy('kind')->get();
        }
        $info['recent'] = AuditEntry::with('actor')
            ->when(! $user->supervises(),fn ($q) => $q->where('actor_id',$user->id))
            ->latest('id')->limit(8)->get();

        return view('admin.dashboard',$info);
    }

    public function calendar(Request $request): View
    {
        $user = $request->user();
        $key = $request->query('month') ?? substr(Dates::fa(today()),0,7);
        abort_unless(is_string($key) && strlen($key) < 20,422);
        try {
            $first = CarbonImmutable::parse(Dates::gregorian($key.'/01'));
        } catch (InvalidArgumentException $exception) {
            abort(422,'ماه نامعتبر است.');
        }
        $last = $first->addDays(28);
        while (substr(Dates::fa($last->addDay()),0,7) === substr(Dates::fa($first),0,7)) {
            $last = $last->addDay();
        }
        $bounds = [$first->toDateString(),$last->toDateString()];
        $events = [];
        if ($user->seesSales()) {
            $opps = Opportunity::visibleTo($user)->whereNotIn('stage',['lost','converted'])->whereBetween('follow_up_on',$bounds);
            foreach ($opps->cursor() as $item) {
                $events[$item->follow_up_on->toDateString()][] = ['پیگیری',$item->title,route('admin.opportunities.show',$item)];
            }
        }
        if ($user->seesProjects()) {
            foreach (Project::visibleTo($user)->whereIn('status',['active','paused'])->whereBetween('ends_on',$bounds)->cursor() as $item) {
                $events[$item->ends_on->toDateString()][] = ['پایان پروژه',$item->title,route('admin.projects.show',$item)];
            }
            foreach (ProjectTask::visibleTo($user)->where('status','!=','done')->whereBetween('due_on',$bounds)->cursor() as $item) {
                $events[$item->due_on->toDateString()][] = ['وظیفه',$item->title,route('admin.tasks',['q'=>$item->title])];
            }
        }

        return view('admin.calendar',compact('first','last','events'));
    }

    public function export(Request $request, Portfolio $portfolio, string $report): StreamedResponse
    {
        Gate::authorize(in_array($report,['projects','tasks'],true) ? 'projects' : 'sales');
        [$builder,$headers,$map] = match ($report) {
            'projects' => [$portfolio->projects($request), ['شماره','پروژه','مشتری','مسئول','مرحله','وضعیت','شروع','پایان','کل وظایف','تکمیل','درصد'],
                fn ($p) => [$p->id,$p->title,$p->customer->name,$p->assignee->name,Project::PHASES[$p->phase],Project::STATUSES[$p->status],Dates::fa($p->starts_on),Dates::fa($p->ends_on),$p->tasks_count,$p->done_count,$p->progress() ?? '']],
            'tasks' => [$portfolio->tasks($request), ['شماره','وظیفه','پروژه','مسئول','وضعیت','موعد'],
                fn ($t) => [$t->id,$t->title,$t->project->title,$t->assignee->name,ProjectTask::STATUSES[$t->status],Dates::fa($t->due_on)]],
            'briefs','opportunities' => [$portfolio->opportunities($request,$report === 'briefs'), ['شماره','فرصت','کد درخواست','نوع درخواست','خدمت','بودجه ریال','مشتری','سازمان','مسئول','مرحله','موعد پیگیری','ثبت'],
                fn ($o) => [$o->id,$o->title,$o->brief?->code,\App\Services\Admin\Intake::KINDS[$o->brief?->kind]??'',$o->brief?->service,$o->brief?->budget,$o->customer->name,$o->customer->organization?->name,$o->assignee?->name,Opportunity::STAGES[$o->stage],Dates::fa($o->follow_up_on),Dates::fa($o->created_at)]],
            default => abort(404),
        };
        Audit::record('درخواست خروجی گزارش',null,$report);

        return response()->streamDownload(static function () use ($builder,$headers,$map) {
            $out = fopen('php://output','wb');
            fwrite($out,"\xEF\xBB\xBF");
            fputcsv($out,$headers,',','"','');
            foreach ($builder->lazyById(250) as $record) {
                $cells = array_map(static function ($value) {
                    $text = (string) $value;
                    return preg_match('/^[\p{C}\p{Z}\s]*[=+\-@＝＋－＠]/u',$text) ? "'".$text : $text;
                },$map($record));
                fputcsv($out,$cells,',','"','');
            }
            fclose($out);
        },'besta-'.$report.'-'.today()->format('Ymd').'.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
