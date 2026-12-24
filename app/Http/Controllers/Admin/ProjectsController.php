<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ProjectRequest;
use App\Models\{AuditEntry, Opportunity, Project, ProjectArtifact, ProjectTask};
use App\Services\Admin\{Audit, Portfolio};
use App\Support\Dates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

final class ProjectsController
{
    public function index(Request $request, Portfolio $portfolio): View
    {
        $projects = $portfolio->projects($request)->latest('id')->paginate(20)->withQueryString();

        return view('admin.projects',['projects'=>$projects,'people'=>Portfolio::people(true)]);
    }

    public function show(Project $project): View
    {
        Gate::authorize('view',$project);
        $project->load(['customer.organization','assignee']);
        $project->loadCount(['tasks','tasks as done_count'=>fn ($q) => $q->where('status','done')]);
        $tasks = $project->tasks()->with('assignee')->orderBy('due_on')->paginate(16,['*'],'taskPage')->withQueryString();
        $artifacts = $project->artifacts()->with('actor')->latest('id')->paginate(12,['*'],'filePage')->withQueryString();
        $history = AuditEntry::with('actor')->where('subject_type','Project')->where('subject_id',$project->id)->latest('id')->paginate(12,['*'],'historyPage')->withQueryString();

        return view('admin.project',compact('project','tasks','artifacts','history') + ['managers'=>Portfolio::people(true)]);
    }

    public function create(ProjectRequest $request): RedirectResponse
    {
        $data = $request->projectData();
        $project = DB::transaction(function () use ($data) {
            $project = Project::create($data);
            Audit::record('ثبت پروژه',$project);

            return $project;
        });

        return redirect()->route('admin.projects.show',$project)->with('success','پروژه ثبت شد.');
    }

    public function convert(ProjectRequest $request, Opportunity $opportunity): RedirectResponse
    {
        Gate::authorize('update',$opportunity);
        $data = $request->projectData();
        unset($data['phase'],$data['status']);
        $project = DB::transaction(function () use ($request,$opportunity,$data) {
            $sale = Opportunity::lockForUpdate()->findOrFail($opportunity->id);
            Gate::authorize('update',$sale);
            if ($sale->stage !== 'agreed' || $sale->project()->exists()) {
                throw ValidationException::withMessages(['stage'=>'فقط فرصت در مرحله توافق و بدون پروژه قابل تبدیل است.']);
            }
            $project = $sale->project()->create($data + ['customer_id'=>$sale->customer_id]);
            $sale->update(['stage'=>'converted','follow_up_on'=>null]);
            $sale->activities()->create([
                'actor_id'=>$request->user()->id,'kind'=>'system',
                'description'=>'تغییر مرحله از توافق به تبدیل به پروژه شماره '.$project->id,
            ]);
            Audit::record('تبدیل فرصت به پروژه',$sale,'پروژه شماره '.$project->id);
            Audit::record('شروع پروژه از فرصت توافق‌شده',$project);

            return $project;
        });

        return redirect()->to($request->user()->can('view',$project)
            ? route('admin.projects.show',$project)
            : route('admin.opportunities.show',$opportunity))->with('success','پروژه ثبت شد.');
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update',$project);
        $data = $request->projectData();
        DB::transaction(function () use ($project,$data) {
            $record = Project::lockForUpdate()->findOrFail($project->id);
            Gate::authorize('update',$record);
            $previous = Project::PHASES[$record->phase].' / '.Project::STATUSES[$record->status];
            $record->update($data);
            Audit::record('ویرایش پروژه',$record,$previous.' ← '.Project::PHASES[$record->phase].' / '.Project::STATUSES[$record->status]);
        });

        return back()->with('success','پروژه ذخیره شد.');
    }

    public function tasks(Request $request, Portfolio $portfolio): View
    {
        $tasks = $portfolio->tasks($request)->orderBy('due_on')->orderBy('id')->paginate(24)->withQueryString();

        return view('admin.tasks',['tasks'=>$tasks,'people'=>Portfolio::people(true)]);
    }

    public function addTask(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update',$project);
        $data = $request->validate([
            'task_title'=>['required','string','max:180'], 'description'=>['nullable','string','max:4000'],
            'due_on'=>['required','string','max:16'],
            'assignee_id'=>$request->user()->supervises() ? ['required','integer',
                Rule::exists('users','id')->where(fn ($q) => $q->where('active',true)->whereIn('role',['owner','manager']))] : ['prohibited'],
        ]);
        try {
            $date = Dates::gregorian($data['due_on']);
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['due_on'=>'تاریخ موعد وظیفه معتبر نیست.']);
        }
        DB::transaction(function () use ($project,$data,$date) {
            $record = Project::lockForUpdate()->findOrFail($project->id);
            Gate::authorize('update',$record);
            $task = $record->tasks()->create([
                'title'=>$data['task_title'],'description'=>$data['description'] ?? null,
                'due_on'=>$date, 'assignee_id'=>$data['assignee_id'] ?? $record->assignee_id,
            ]);
            Audit::record('ثبت وظیفه',$record,'وظیفه شماره '.$task->id);
        });

        return back()->with('success','وظیفه ثبت شد.');
    }

    public function updateTask(Request $request, ProjectTask $task): RedirectResponse
    {
        Gate::authorize('update',$task);
        $data = $request->validate(['status'=>['required',Rule::in(array_keys(ProjectTask::STATUSES))]]);
        DB::transaction(function () use ($task,$data) {
            $record = ProjectTask::lockForUpdate()->findOrFail($task->id);
            Gate::authorize('update',$record);
            $text = 'وظیفه شماره '.$record->id.'، '.ProjectTask::STATUSES[$record->status].' ← '.ProjectTask::STATUSES[$data['status']];
            $record->update($data + ['completed_at'=>$data['status'] === 'done' ? ($record->completed_at ?? now()) : null]);
            Audit::record('وضعیت وظیفه',$record->project,$text);
        });

        return back()->with('success','وضعیت وظیفه به‌روز شد.');
    }

    public function addArtifact(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update',$project);
        $data = $request->validate([
            'kind'=>['required',Rule::in(array_keys(ProjectArtifact::TYPES))],
            'artifact_title'=>['required','string','max:180'],
            'notes'=>['nullable','required_without:file','string','max:4000'],
            'file'=>['bail','nullable','required_without:notes','file','max:3072','mimetypes:application/pdf,image/jpeg,image/png','extensions:pdf,jpeg,jpg,png',new \App\Rules\PrivateFile],
        ]);
        $path = null;
        $file = $request->file('file');
        try {
            if ($file) {
                $path = $file->store('private-projects/'.$project->id,'local');
                abort_if(! $path,503,'ذخیره مستند ممکن نشد.');
            }
            DB::transaction(function () use ($request,$project,$data,$file,$path) {
                $record = Project::lockForUpdate()->findOrFail($project->id);
                Gate::authorize('update',$record);
                $record->artifacts()->create([
                    'actor_id'=>$request->user()->id, 'kind'=>$data['kind'], 'title'=>$data['artifact_title'],
                    'notes'=>$data['notes'] ?? null, 'path'=>$path, 'mime'=>$file?->getMimeType(), 'bytes'=>$file?->getSize(),
                ]);
                Audit::record('ثبت '.ProjectArtifact::TYPES[$data['kind']],$record);
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return back()->with('success','سند پروژه ثبت شد.');
    }

    public function download(Project $project, int $id): StreamedResponse
    {
        Gate::authorize('view',$project);
        $artifact = $project->artifacts()->findOrFail($id);
        abort_unless($artifact->path && str_starts_with($artifact->path,'private-projects/'.$project->id.'/')
            && Storage::disk('local')->exists($artifact->path),404);
        Audit::record('دریافت فایل پروژه',$project,'سند شماره '.$artifact->id);

        return Storage::disk('local')->download($artifact->path,'project-'.$project->id.'-'.$artifact->id.'.'.pathinfo($artifact->path,PATHINFO_EXTENSION),[
            'Content-Type'=>'application/octet-stream','X-Content-Type-Options'=>'nosniff',
        ]);
    }
}
