@extends('admin.layout')
@section('title',$customer->name)
@section('content')
<section class="card">
<div class="row">
<h2>مشتری شماره {{ $customer->id }}</h2>
@if($customer->organization)<a href="{{ route('admin.organizations.show',$customer->organization) }}">{{ $customer->organization->name }}</a>@endif
</div>
<div class="actions"><bdi>{{ $customer->phone }}</bdi><bdi>{{ $customer->email ?? '—' }}</bdi></div>
@can('owner')
<details @if($errors->any()) open @endif><summary>ویرایش پرونده</summary>@include('admin.directory-form',['record'=>$customer,'org'=>false])</details>
<div class="actions"><a class="btn" href="{{ route('admin.opportunities',['customer'=>$customer->id]) }}">+ فرصت فروش</a><a class="btn" href="{{ route('admin.projects',['customer'=>$customer->id]) }}">+ پروژه مستقل</a></div>
@endcan
</section>
@can('sales')<section class="card"><h2>سوابق فروش و درخواست‌ها</h2>@include('admin.sales-list')</section>@endcan
@can('projects')<section class="card"><h2>پروژه‌ها</h2>@include('admin.project-list')</section>@endcan
@endsection
