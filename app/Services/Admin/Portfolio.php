<?php

namespace App\Services\Admin;

use App\Models\{Customer, Opportunity, Organization, Project, ProjectTask, User};
use App\Support\Dates;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

final class Portfolio
{
    public static function people(bool $projects = false): \Illuminate\Support\Collection
    {
        return (auth()->user()->supervises() || ($projects && auth()->user()->seesSales()))
            ? User::where('active',true)->whereIn('role',$projects ? ['owner','manager'] : ['owner','sales'])->orderBy('name')->get(['id','name'])
            : collect();
    }

    public static function ownerFields(): array
    {
        return auth()->user()->supervises() ? [] : ['assignee_id'=>auth()->id()];
    }

    public function opportunities(Request $request, bool $briefs = false): Builder
    {
        $filter = $this->filters($request, [
            'stage'=>['nullable', Rule::in(array_keys(Opportunity::STAGES))],
            'kind'=>['nullable', Rule::in(array_keys(Intake::KINDS))],
            'service'=>['nullable','string','max:120'],
            'brief_id'=>['nullable','integer','min:1'],
            'due'=>['nullable','boolean'],
            'unassigned'=>['nullable','boolean'],
        ]);
        $query = Opportunity::visibleTo($request->user())->with(['customer.organization','assignee','brief:id,code,kind,service,budget'])
            ->when($briefs, fn ($q) => $q->whereNotNull('brief_id'))
            ->when($filter['brief_id'] ?? null, fn ($q,$id) => $q->where('brief_id',$id))
            ->when($filter['service'] ?? null,fn($q,$service)=>$q->whereHas('brief',fn($b)=>$b->where('service',$service)))
            ->when($filter['kind'] ?? null, fn ($q,$kind) => $q->whereHas('brief',fn ($b) => $b->where('kind',$kind)))
            ->when($filter['stage'] ?? null, fn ($q,$stage) => $q->where('stage',$stage))
            ->when($filter['due'] ?? false, fn ($q) => $q->due())
            ->when($filter['unassigned'] ?? false, fn ($q) => $q->whereNull('assignee_id'))
            ->when($filter['q'] ?? null, fn ($q,$term) => $q->where(function ($sub) use ($term) {
                $sub->where('title','like',"%$term%")
                    ->orWhereHas('customer',fn ($c) => $this->findCustomers($c,$term))
                    ->orWhereHas('brief',fn ($b) => $b->where('code','like',"%$term%"));
            }));

        return $this->range($query,$filter);
    }

    public function projects(Request $request): Builder
    {
        $filter = $this->filters($request, [
            'status'=>['nullable',Rule::in(array_keys(Project::STATUSES))],
            'phase'=>['nullable',Rule::in(array_keys(Project::PHASES))],
        ]);
        $query = Project::visibleTo($request->user())->with(['customer.organization','assignee'])->withProgress()
            ->when($filter['status'] ?? null, fn ($q,$status) => $q->where('status',$status))
            ->when($filter['phase'] ?? null, fn ($q,$phase) => $q->where('phase',$phase))
            ->when($filter['q'] ?? null, fn ($q,$term) => $q->where(fn ($sub) => $sub->where('title','like',"%$term%")
                ->orWhereHas('customer',fn ($c) => $this->findCustomers($c,$term))));

        return $this->range($query,$filter);
    }

    public function tasks(Request $request): Builder
    {
        $filter = $this->filters($request, [
            'status'=>['nullable',Rule::in(array_keys(ProjectTask::STATUSES))],
            'due'=>['nullable','boolean'],
        ]);
        $query = ProjectTask::visibleTo($request->user())->with(['project','assignee'])
            ->when($filter['status'] ?? null, fn ($q,$status) => $q->where('status',$status))
            ->when($filter['due'] ?? false, fn ($q) => $q->where('status','!=','done')->where('due_on','<=',today()->toDateString()))
            ->when($filter['q'] ?? null, fn ($q,$term) => $q->where('title','like',"%$term%"));

        return $this->range($query,$filter);
    }

    public function contacts(Request $request, bool $organizations): Builder
    {
        $filter = $request->validate(['q'=>['nullable','string','max:100']]);
        if ($organizations) {
            return Organization::visibleTo($request->user())
                ->withCount(['customers'=>fn ($q) => $q->visibleTo($request->user())])
                ->when($filter['q'] ?? null, fn ($q,$term) => $q->where('name','like',"%$term%"));
        }

        return Customer::visibleTo($request->user())->with('organization')
            ->when($filter['q'] ?? null, fn ($q,$term) => $this->findCustomers($q,$term));
    }

    private function findCustomers(Builder $builder, string $term): void
    {
        $builder->where(fn ($q) => $q->where('name','like',"%$term%")
            ->orWhere('phone','like',"%$term%")
            ->orWhere('email','like',"%$term%")
            ->orWhereHas('organization',fn ($o) => $o->where('name','like',"%$term%")));
    }

    private function filters(Request $request, array $specific): array
    {
        $filters = $request->validate($specific + [
            'q'=>['nullable','string','max:100'],
            'assignee_id'=>['nullable','integer','min:1'],
            'from'=>['nullable','string','max:16'], 'to'=>['nullable','string','max:16'],
        ]);
        foreach (['from','to'] as $key) {
            if (isset($filters[$key])) {
                try {
                    $filters[$key] = Dates::gregorian($filters[$key]);
                } catch (InvalidArgumentException $exception) {
                    throw ValidationException::withMessages([$key=>'تاریخ شمسی نامعتبر است.']);
                }
            }
        }
        if (isset($filters['from'],$filters['to']) && $filters['from'] > $filters['to']) {
            throw ValidationException::withMessages(['to'=>'بازه زمانی وارونه است.']);
        }

        return $filters;
    }

    private function range(Builder $query, array $filter): Builder
    {
        return $query->when($filter['assignee_id'] ?? null, fn ($q,$id) => $q->where('assignee_id',$id))
            ->when($filter['from'] ?? null, fn ($q,$date) => $q->where('created_at','>=',$date.' 00:00:00'))
            ->when($filter['to'] ?? null, fn ($q,$date) => $q->where('created_at','<=',$date.' 23:59:59'));
    }
}
