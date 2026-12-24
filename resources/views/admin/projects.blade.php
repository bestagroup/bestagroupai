@extends('admin.layout')
@section('title','پروژه‌ها')
@section('content')
@can('owner')
<details class="card" @if($errors->any() || request('customer')) open @endif>
<summary>+ پروژه مستقل</summary>
@include('admin.project-form',['work'=>null,'source'=>null,'managers'=>$people])
</details>
@endcan
@include('admin.filters',['report'=>'projects','options'=>['phase'=>['مرحله',\App\Models\Project::PHASES],'status'=>['وضعیت',\App\Models\Project::STATUSES]]])
<section class="card">
<h2>{{ $projects->total() }} پروژه</h2>
@include('admin.project-list')
</section>
@endsection
