@extends('admin.layout')
@section('title',$opportunity->title)
@section('content')
<section class="card">
<div class="row">
<a href="{{ route('admin.customers.show',$opportunity->customer_id) }}">{{ $opportunity->customer->name }}</a>
<bdi>{{ $opportunity->customer->phone }}</bdi>
<span class="badge">{{ \App\Models\Opportunity::STAGES[$opportunity->stage] }}</span>
@if($opportunity->brief)<a class="btn" href="{{ url('/admin/briefs/'.$opportunity->brief_id) }}">مشاهده بریف و پیوست‌ها</a>@endif
@if($opportunity->project && auth()->user()->can('view',$opportunity->project))<a class="btn" href="{{ route('admin.projects.show',$opportunity->project) }}">پروژه مرتبط</a>@endif
</div>
@if($opportunity->stage !== 'converted')
@include('admin.sale-form',['deal'=>$opportunity])
@endif
</section>
@if($opportunity->stage==='agreed')
<details class="card" @if($errors->any()) open @endif><summary>تبدیل فرصت توافق‌شده به پروژه</summary>
@include('admin.project-form',['work'=>null,'source'=>$opportunity])
</details>
@endif
<div class="grid">
<form class="card stack" action="{{ route('admin.opportunities.activity',$opportunity) }}" method="post">
@csrf
<h2>ثبت فعالیت</h2>
<label>نوع فعالیت<select name="kind">
@foreach(\App\Models\CrmActivity::TYPES as $key=>$name)
<option value="{{ $key }}" @selected(old('kind')===$key)>{{ $name }}</option>
@endforeach
</select></label>
<label>شرح فعالیت<textarea name="description" maxlength="4000" required>{{ old('description') }}</textarea></label>
@if(!in_array($opportunity->stage,['lost','converted']))
<label>موعد پیگیری بعدی، اختیاری<input name="next" value="{{ old('next') }}" placeholder="1405/01/01" dir="ltr"></label>
@endif
<button class="primary">ثبت فعالیت</button>
</form>
<section class="card"><h2>تاریخچه ارتباط و تغییر مرحله</h2>
@foreach($activities as $event)
<div><span class="badge">{{ \App\Models\CrmActivity::TYPES[$event->kind] ?? 'سامانه' }}</span>
<small>{{ $event->actor?->name }} · <bdi>{{ \App\Support\Dates::fa($event->created_at) }} {{ $event->created_at->format('H:i') }}</bdi></small>
<p>{{ $event->description }}</p>
@if($event->follow_up_on)<small>پیگیری در <bdi>{{ \App\Support\Dates::fa($event->follow_up_on) }}</bdi></small>@endif
</div>
@endforeach
@include('admin.pages',['p'=>$activities])
</section>
</div>
@endsection
