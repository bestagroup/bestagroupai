@extends('web.shell',['title'=>'رسید درخواست | بستا'])
@section('content')
<div class="wrap block detail"><div class="eyebrow">رسید درخواست</div><h1>درخواست شما ثبت شد</h1>
<p>برای پیگیری، این کد را نگه دارید و هنگام تماس اعلام کنید.</p>
<p class="ref"><bdi>{{ $code }}</bdi></p>
<a class="pill gold" href="/">بازگشت به خانه</a></div>
@endsection
