@extends('admin.layout')
@section('title',$organization->name)
@section('content')
<section class="card">
<h2>سازمان شماره {{ $organization->id }}</h2>
<div class="row"><span>حوزه فعالیت · {{ $organization->industry ?? '—' }}</span><bdi>{{ $organization->phone ?? '—' }}</bdi></div>
@can('owner')
<p>{{ $organization->address }}</p>
<details @if($errors->any()) open @endif><summary>ویرایش پرونده</summary>@include('admin.directory-form',['record'=>$organization,'org'=>true])</details>
@endcan
</section>
<section class="card">
<div class="row"><h2>مشتریان سازمان</h2>@can('owner')<a class="btn" href="{{ route('admin.customers',['organization'=>$organization->id]) }}">ثبت مشتری</a>@endcan</div>
@forelse($customers as $customer)<a class="line" href="{{ route('admin.customers.show',$customer) }}">{{ $customer->name }}<bdi>{{ $customer->phone }}</bdi></a>
@empty<p class="empty">مشتری ثبت نشده است.</p>@endforelse
@include('admin.pages',['p'=>$customers])
</section>
@endsection
