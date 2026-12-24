@extends('admin.layout')
@section('title',$briefs ? 'درخواست‌ها و بریف‌ها' : 'فرصت‌های فروش')
@section('content')
@if(!$briefs)
@can('owner')
<details class="card" @if($errors->any() || request('customer')) open @endif>
<summary>+ فرصت جدید</summary>
@include('admin.sale-form',['deal'=>null])
</details>
@endcan
@endif
@include('admin.filters',['report'=>$briefs ? 'briefs' : 'opportunities','options'=>['stage'=>['مرحله',\App\Models\Opportunity::STAGES],'kind'=>['نوع درخواست',\App\Services\Admin\Intake::KINDS],'service'=>['خدمت',\App\Models\Content::where('kind','service')->pluck('title','slug')]]])
<section class="card">
<h2>{{ $opportunities->total() }} نتیجه</h2>
@include('admin.sales-list')
</section>
@endsection
