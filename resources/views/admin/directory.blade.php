@extends('admin.layout')
@section('title',$organizations ? 'سازمان‌ها' : 'مشتریان')
@section('content')
@can('owner')
<details class="card" @if($errors->any()) open @endif>
<summary>+ ثبت {{ $organizations ? 'سازمان' : 'مشتری' }}</summary>
@include('admin.directory-form',['record'=>null,'org'=>$organizations])
</details>
@endcan
@include('admin.filters')
<section class="card">
<h2>{{ $rows->total() }} پرونده</h2>
<div class="table-wrap">
<table><thead><tr><th>شماره</th><th>نام</th><th>تلفن</th>
@if($organizations)<th>حوزه فعالیت</th><th>مشتری</th>@else<th>سازمان</th><th>ایمیل</th>@endif
</tr></thead><tbody>
@forelse($rows as $record)
<tr><td>{{ $record->id }}</td><td><a href="{{ route($organizations ? 'admin.organizations.show' : 'admin.customers.show',$record) }}">{{ $record->name }}</a></td><td><bdi>{{ $record->phone ?? '—' }}</bdi></td>
@if($organizations)<td>{{ $record->industry ?? '—' }}</td><td>{{ $record->customers_count }}</td>
@else<td>{{ $record->organization?->name ?? '—' }}</td><td><bdi>{{ $record->email ?? '—' }}</bdi></td>@endif
</tr>
@empty<tr><td colspan="5">پرونده‌ای پیدا نشد.</td></tr>@endforelse
</tbody></table>
</div>
@include('admin.pages',['p'=>$rows])
</section>
@endsection
