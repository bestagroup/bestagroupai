<div class="table-wrap">
<table><thead><tr><th>فرصت</th><th>مشتری</th><th>درخواست</th><th>مرحله</th><th>مسئول</th><th>پیگیری</th></tr></thead><tbody>
@forelse($opportunities as $deal)
<tr><td><a href="{{ route('admin.opportunities.show',$deal) }}">{{ $deal->title }}</a></td>
<td><a href="{{ route('admin.customers.show',$deal->customer_id) }}">{{ $deal->customer->name }}</a></td>
<td>@if($deal->brief)<a href="{{ url('/admin/briefs/'.$deal->brief_id) }}"><bdi>{{ $deal->brief->code }}</bdi></a><br><small>{{ \App\Services\Admin\Intake::KINDS[$deal->brief->kind]??'' }} · {{ $deal->brief->service }}</small>@else — @endif</td>
<td><span class="badge">{{ \App\Models\Opportunity::STAGES[$deal->stage] }}</span></td><td>{{ $deal->assignee?->name ?? 'بدون مسئول' }}</td>
<td><bdi>{{ \App\Support\Dates::fa($deal->follow_up_on) }}</bdi></td></tr>
@empty<tr><td colspan="6">فرصتی پیدا نشد.</td></tr>@endforelse
</tbody></table>
</div>
@include('admin.pages',['p'=>$opportunities])
