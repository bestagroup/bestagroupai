@extends('admin.layout')
@section('title','رسانه و اطلاعات تماس')
@section('content')
<div class="stack">
@can('owner')
<form class="card stack" method="post" action="/admin/contact">@csrf @method('put')
<h2>اطلاعات عمومی تماس</h2><div class="grid grid-3">
<label>تلفن<input name="phone" dir="ltr" value="{{ old('phone',$info->phone) }}"></label><label>ایمیل<input type="email" name="email" dir="ltr" value="{{ old('email',$info->email) }}"></label>
<label>نشانی<input name="address" value="{{ old('address',$info->address) }}"></label></div>
<button class="btn primary">ذخیره اطلاعات تماس</button></form>
@endcan
<form method="post" class="card stack" enctype="multipart/form-data" action="/admin/media">@csrf
<h2>افزودن تصویر عمومی</h2><p>فایل‌های این کتابخانه عمومی هستند. پیوست مشتری را اینجا بارگذاری نکنید.</p>
<label>تصویر تا ۴ مگابایت<input type="file" name="image" required accept="image/png,image/jpeg,image/webp"></label>
<label>توصیف تصویر<input name="alt" required maxlength="190"></label><button class="btn primary">بارگذاری تصویر</button>
</form>
<div class="grid grid-3">@foreach($images as $image)
<div class="card stack"><img width="220" style="max-width:100%" loading="lazy" src="{{ asset($image->path) }}" alt="{{ $image->alt }}"><span>{{ $image->id }} · {{ $image->alt }}</span>
@if($image->managed)<details><summary>حذف</summary><form action="/admin/media/{{ $image->id }}" method="post">@csrf @method('delete')<button class="btn danger">حذف از کتابخانه</button></form></details>@endif</div>
@endforeach</div>
<div class="actions">@if($images->previousPageUrl())<a href="{{ $images->previousPageUrl() }}">قبلی</a>@endif @if($images->nextPageUrl())<a href="{{ $images->nextPageUrl() }}">بعدی</a>@endif</div>
</div>
@endsection
