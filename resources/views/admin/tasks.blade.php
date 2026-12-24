@extends('admin.layout')
@section('title','وظایف')
@section('content')
@include('admin.filters',['report'=>'tasks','options'=>['status'=>['وضعیت',\App\Models\ProjectTask::STATUSES]]])
<section class="card">
<h2>{{ $tasks->total() }} وظیفه</h2>
@include('admin.task-list')
</section>
@endsection
