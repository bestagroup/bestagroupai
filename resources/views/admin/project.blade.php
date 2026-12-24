@extends('admin.layout')
@section('title',$project->title)
@section('content')
<section class="card">
<div class="row"><a href="{{ route('admin.customers.show',$project->customer_id) }}">{{ $project->customer->name }}</a>
<span>مسئول · {{ $project->assignee->name }}</span>
<span class="badge">{{ \App\Models\Project::PHASES[$project->phase] }} · {{ \App\Models\Project::STATUSES[$project->status] }}</span>
@if($project->opportunity_id && auth()->user()->supervises())<a href="{{ route('admin.opportunities.show',$project->opportunity_id) }}">فرصت مرتبط</a>@endif
</div>
<div class="row"><span>از <bdi>{{ \App\Support\Dates::fa($project->starts_on) }}</bdi> تا <bdi>{{ \App\Support\Dates::fa($project->ends_on) }}</bdi></span>
<strong>{{ $project->progress() === null ? 'بدون وظیفه' : $project->progress().'٪ پیشرفت' }}</strong></div>
@if($project->tasks_count)
<progress max="{{ $project->tasks_count }}" value="{{ $project->done_count }}" aria-label="پیشرفت وظایف"></progress>
<small>{{ $project->done_count }} از {{ $project->tasks_count }} وظیفه انجام شده است.</small>
@endif
<p>{{ $project->scope }}</p>
<details @if($errors->hasAny(['starts_on','ends_on','title'])) open @endif><summary>ویرایش مشخصات و وضعیت</summary>
@include('admin.project-form',['work'=>$project,'source'=>null])
</details>
</section>
<section class="card">
<h2>وظایف پروژه</h2>
<details @if($errors->hasAny(['task_title','due_on'])) open @endif><summary>+ ثبت وظیفه</summary>
<form class="stack" action="{{ route('admin.projects.addTask',$project) }}" method="post">
@csrf
<div class="grid">
<label>عنوان وظیفه<input required name="task_title" value="{{ old('task_title') }}"></label>
<label>موعد شمسی<input required name="due_on" dir="ltr" placeholder="1405/01/01" value="{{ old('due_on') }}"></label>
@can('owner')
<label>مسئول<select name="assignee_id" required>
@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected(old('assignee_id',$project->assignee_id)==$manager->id)>{{ $manager->name }}</option>@endforeach
</select></label>
@endcan
<label>توضیحات<textarea name="description">{{ old('description') }}</textarea></label>
</div>
<div class="actions"><button class="primary">ثبت وظیفه</button></div>
</form>
</details>
@include('admin.task-list')
</section>
<div class="grid">
<section class="card">
<h2>مستندات و تحویل‌ها</h2>
<details @if($errors->hasAny(['artifact_title','notes','file'])) open @endif><summary>+ افزودن مستند یا تحویل</summary>
<form class="stack" method="post" enctype="multipart/form-data" action="{{ route('admin.projects.artifacts',$project) }}">
@csrf
<label>نوع ثبت<select name="kind">@foreach(\App\Models\ProjectArtifact::TYPES as $key=>$name)<option value="{{ $key }}" @selected(old('kind')===$key)>{{ $name }}</option>@endforeach</select></label>
<label>عنوان سند<input required name="artifact_title" value="{{ old('artifact_title') }}"></label>
<label>شرح یا صورت تحویل<textarea name="notes">{{ old('notes') }}</textarea></label>
<label>پیوست خصوصی<input type="file" name="file" accept=".pdf,.jpeg,.jpg,.png"></label>
<small>شرح یا فایل الزامی است. PDF، JPEG یا PNG تا ۳ مگابایت.</small>
<button class="primary">ثبت در پرونده</button>
</form>
</details>
@forelse($artifacts as $item)
<div class="line"><div>
<span class="badge">{{ \App\Models\ProjectArtifact::TYPES[$item->kind] }}</span> {{ $item->title }}
<small>{{ $item->actor->name }} · <bdi>{{ \App\Support\Dates::fa($item->created_at) }}</bdi></small>
<p>{{ $item->notes }}</p></div>
@if($item->path)<a href="{{ route('admin.projects.download',[$project,$item]) }}">دانلود</a>@endif</div>
@empty<p class="empty">هنوز سندی ثبت نشده است.</p>@endforelse
@include('admin.pages',['p'=>$artifacts])
</section>
<section class="card"><h2>تاریخچه پروژه</h2>
@include('admin.history',['events'=>$history])
@include('admin.pages',['p'=>$history])
</section>
</div>
@endsection
