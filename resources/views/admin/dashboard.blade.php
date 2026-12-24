@extends('admin.layout')
@section('title',request()->routeIs('admin.reports') ? 'گزارش عملکرد' : 'نمای کلی')
@section('content')
@if(request()->routeIs('admin.reports'))
<section class="card">
<h2>خروجی گزارش‌ها</h2>
<p class="muted">برای گزارش محدود به بازه یا مسئول، ابتدا فهرست را فیلتر کنید و همان‌جا خروجی بگیرید.</p>
<div class="actions">
@can('sales')
<a class="btn" href="{{ route('admin.export','briefs') }}">درخواست‌ها · CSV</a>
<a class="btn" href="{{ route('admin.export','opportunities') }}">فرصت‌ها · CSV</a>
@endcan
@can('projects')
<a class="btn" href="{{ route('admin.export','projects') }}">پروژه‌ها · CSV</a>
<a class="btn" href="{{ route('admin.export','tasks') }}">وظایف · CSV</a>
@endcan
</div>
</section>
@endif
@can('crm')
<section class="metrics">
@can('sales')
<a class="stat focus" href="{{ route('admin.briefs',['stage'=>'new']) }}">درخواست جدید<strong>{{ $new }}</strong></a>
<a class="stat" href="{{ route('admin.opportunities',['due'=>1]) }}">تا امروز نیازمند پیگیری<strong>{{ $dueCount }}</strong></a>
@can('owner')<a class="stat" href="{{ route('admin.opportunities',['unassigned'=>1]) }}">فرصت باز بدون مسئول<strong>{{ $unassigned }}</strong></a>@endcan
@endcan
@can('projects')
<a class="stat" href="{{ route('admin.projects',['status'=>'active']) }}">پروژه فعال<strong>{{ $workTotals['active'] ?? 0 }}</strong></a>
<a class="stat" href="{{ route('admin.tasks',['due'=>1]) }}">وظیفه سررسیده<strong>{{ $tasksDue }}</strong></a>
@endcan
<a class="stat" href="{{ route('admin.customers') }}">پرونده مشتری<strong>{{ $customers }}</strong></a>
</section>
<div class="grid">
<section class="card">
<h2>روند جذب مشتری</h2><p class="muted">پرونده‌های تازه در ۱۴ روز اخیر، شامل درخواست‌های تأییدنشده</p>
<div class="bars">
@foreach($trend as $day=>$value)
<div role="img" title="{{ $day }} · {{ $value }}" aria-label="{{ $day }}، {{ $value }} پرونده">
<b>{{ $value }}</b><i style="height:{{ (int)round(112*$value/max(1,max($trend))) }}px"></i><small>{{ substr($day,-2) }}</small>
</div>
@endforeach
</div>
<div class="row"><bdi>{{ array_key_first($trend) }}</bdi><bdi>{{ array_key_last($trend) }}</bdi></div>
</section>
@can('sales')
<section class="card">
<h2>مراحل فروش</h2>
@foreach(\App\Models\Opportunity::STAGES as $key=>$name)
<a href="{{ route('admin.opportunities',['stage'=>$key]) }}" class="meter"><span>{{ $name }}</span>
<progress max="{{ max(1,$stages->max() ?? 0) }}" value="{{ $stages[$key] ?? 0 }}" aria-label="{{ $name }}"></progress><strong>{{ $stages[$key] ?? 0 }}</strong></a>
@endforeach
</section>
<section class="card">
<div class="row"><h2>موعد پیگیری</h2><a href="{{ route('admin.calendar') }}">تقویم</a></div>
@forelse($due as $item)
<a class="line" href="{{ route('admin.opportunities.show',$item) }}"><span>{{ $item->customer->name }} · {{ $item->title }}</span><bdi class="badge">{{ \App\Support\Dates::fa($item->follow_up_on) }}</bdi></a>
@empty<p class="empty">پیگیری سررسیده‌ای وجود ندارد.</p>@endforelse
</section>
@endcan
@can('projects')
<section class="card">
<h2>پیشرفت پروژه‌ها</h2>
<div class="actions">@foreach(\App\Models\Project::STATUSES as $key=>$name)<a class="badge" href="{{ route('admin.projects',['status'=>$key]) }}">{{ $name }} {{ $workTotals[$key] ?? 0 }}</a>@endforeach</div>
@forelse($work as $item)
<a href="{{ route('admin.projects.show',$item) }}" class="line"><span>{{ $item->title }}</span><bdi>{{ $item->progress() === null ? 'بدون وظیفه' : $item->progress().'٪' }}</bdi></a>
@empty<p class="empty">پروژه فعالی وجود ندارد.</p>@endforelse
</section>
@endcan
</div>
@endcan
<div class="grid">
@can('cms')
<section class="card">
<div class="row"><h2>وضعیت محتوا</h2><a href="/admin/content">مدیریت محتوا</a></div>
<div class="table-wrap"><table><thead><tr><th>نوع</th><th>منتشرشده</th><th>کل</th></tr></thead><tbody>
@forelse($content as $item)<tr><td>{{ \App\Models\Content::KINDS[$item->kind] ?? $item->kind }}</td><td>{{ $item->online }}</td><td>{{ $item->total }}</td></tr>
@empty<tr><td colspan="3">محتوایی ثبت نشده است.</td></tr>@endforelse
</tbody></table></div>
</section>
@endcan
<section class="card">
<h2>فعالیت‌های اخیر</h2>
@include('admin.history',['events'=>$recent])
</section>
</div>
@endsection
