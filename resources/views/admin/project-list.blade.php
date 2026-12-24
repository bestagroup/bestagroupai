<div class="table-wrap">
<table><thead><tr><th>پروژه</th><th>مشتری</th><th>مسئول</th><th>مرحله</th><th>وضعیت</th><th>پایان</th><th>پیشرفت وظایف</th></tr></thead><tbody>
@forelse($projects as $work)
<tr>
<td><a href="{{ route('admin.projects.show',$work) }}">{{ $work->title }}</a></td><td>{{ $work->customer->name }}</td><td>{{ $work->assignee->name }}</td>
<td>{{ \App\Models\Project::PHASES[$work->phase] }}</td><td><span class="badge">{{ \App\Models\Project::STATUSES[$work->status] }}</span></td>
<td><bdi>{{ \App\Support\Dates::fa($work->ends_on) }}</bdi></td>
<td>{{ $work->progress() === null ? 'بدون وظیفه' : $work->progress().'٪' }}</td>
</tr>
@empty<tr><td colspan="7">پروژه‌ای پیدا نشد.</td></tr>@endforelse
</tbody></table>
</div>
@include('admin.pages',['p'=>$projects])
