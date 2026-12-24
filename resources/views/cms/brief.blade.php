@extends('admin.layout')
@section('title','جزئیات درخواست')
@section('content')
<div class="card stack">
<h2>{{ $brief->name }} · <bdi>{{ $brief->code }}</bdi></h2>
<p>{{ $brief->company }} | <bdi>{{ $brief->phone }}</bdi> | {{ $brief->email }}</p>
<p>خدمت {{ $brief->service ?: 'مشخص نشده' }} · بودجه {{ $brief->budget===null?'تعیین نشده':$brief->budget.' ریال' }} · زمان {{ $brief->timeline ?: 'تعیین نشده' }}</p>
<p>رضایت ثبت اطلاعات در {{ App\Support\Dates::fa($brief->consented_at) }}، ساعت {{ $brief->consented_at->format('H:i') }}</p>
@foreach($brief->answers as $label=>$answer)<div><strong>{{ $label }}</strong><p style="white-space:pre-line;overflow-wrap:anywhere">{{ $answer }}</p></div>@endforeach
<p style="white-space:pre-line;overflow-wrap:anywhere">{{ $brief->details }}</p>
<div class="actions">@foreach($brief->attachments as $file)<a class="btn" href="/admin/attachments/{{ $file->id }}">دریافت پیوست {{ $loop->iteration }} · {{ $file->mime }}</a>@endforeach
<a class="btn primary" href="/admin/opportunities?brief_id={{ $brief->id }}">پرونده فروش</a></div>
</div>
@endsection
