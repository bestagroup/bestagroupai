@extends('admin.layout')
@section('title','مدیریت محتوا')
@section('content')
<div class="stack">
<nav class="actions">@foreach(App\Models\Content::KINDS as $key=>$name)
<a class="btn {{ $key===$kind?'primary':'' }}" href="/admin/content?kind={{ $key }}">{{ $name }}</a>
@endforeach<a class="btn" href="/admin/media">رسانه و تماس</a></nav>
<section class="card stack">
<form class="row" method="get"><input type="hidden" name="kind" value="{{ $kind }}"><label>جست‌وجو در عنوان<input name="q" value="{{ $q }}"></label><button class="btn">جست‌وجو</button>
@if($kind!=='section')<a class="btn primary" href="/admin/content/new?kind={{ $kind }}">افزودن مورد جدید</a>@endif</form>
<div class="table-wrap"><table><thead><tr><th>عنوان</th><th>ترتیب</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
@forelse($rows as $item)<tr><td>{{ $item->title }}</td><td>{{ $item->position }}</td><td>{{ $item->status==='draft'?'پیش‌نویس':($item->published_at?->isFuture()?'زمان‌بندی شده':'منتشر شده') }}</td><td>
<a class="btn" href="/admin/content/{{ $item->id }}/edit">ویرایش</a>
@if(isset(App\Models\Content::PATHS[$kind]) && $item->status==='published' && !$item->published_at?->isFuture()) <a class="btn" href="{{ $item->path() }}">نمایش</a> @endif
</td></tr>@empty<tr><td colspan="4">موردی پیدا نشد.</td></tr>@endforelse
</tbody></table></div>
<div class="actions">@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">قبلی</a>@endif صفحه {{ $rows->currentPage() }} از {{ $rows->lastPage() }} @if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">بعدی</a>@endif</div>
</section></div>
@endsection
