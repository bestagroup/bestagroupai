<div class="table-wrap"><table><thead><tr><th>عنوان</th><th>پروژه</th><th>مسئول</th><th>موعد</th><th>وضعیت وظیفه</th></tr></thead><tbody>
@forelse($tasks as $task)
<tr>
<td>{{ $task->title }}<small>{{ $task->description }}</small></td>
<td>@can('view',$task->project)<a href="{{ route('admin.projects.show',$task->project) }}">{{ $task->project->title }}</a>@else {{ $task->project->title }} @endcan</td>
<td>{{ $task->assignee->name }}</td>
<td><bdi>{{ \App\Support\Dates::fa($task->due_on) }}</bdi>
@if($task->status!=='done' && $task->due_on->isBefore(today()))<small class="badge">معوق</small>@endif
</td>
<td>
<form class="actions" action="{{ route('admin.tasks.update',$task) }}" method="post">
@csrf @method('PATCH')
<label><select name="status" aria-label="وضعیت {{ $task->title }}">
@foreach(\App\Models\ProjectTask::STATUSES as $key=>$name)<option value="{{ $key }}" @selected($task->status===$key)>{{ $name }}</option>@endforeach
</select></label>
<button>ثبت</button>
</form>
</td>
</tr>
@empty<tr><td colspan="5">وظیفه‌ای پیدا نشد.</td></tr>@endforelse
</tbody></table></div>
@include('admin.pages',['p'=>$tasks])
