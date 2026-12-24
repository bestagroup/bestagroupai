@extends('admin.layout')
@section('title','تقویم کاری')
@section('content')
@php
$month = fn($date)=>substr(\App\Support\Dates::fa($date),0,7);
$days = ['شنبه','یکشنبه','دوشنبه','سه‌شنبه','چهارشنبه','پنجشنبه','جمعه'];
$offset = ($first->dayOfWeek+1)%7;
@endphp
<section class="card">
<div class="row"><h2><bdi>{{ $month($first) }}</bdi></h2>
<div class="actions">
@if($month($first)>'1200/01')<a class="btn" href="{{ route('admin.calendar',['month'=>$month($first->subDay())]) }}">ماه قبل</a>@endif
<a class="btn" href="{{ route('admin.calendar') }}">امروز</a>
@if($month($first)<'1599/12')<a class="btn" href="{{ route('admin.calendar',['month'=>$month($last->addDay())]) }}">ماه بعد</a>@endif
</div></div>
<div class="cal">
@foreach($days as $day)<b>{{ $day }}</b>@endforeach
@for($i=0;$i<$offset;$i++)<span></span>@endfor
@for($d=$first;$d->lte($last);$d=$d->addDay())
<div @class(['today'=>$d->isToday()])>
<strong>{{ substr(\App\Support\Dates::fa($d),-2) }}</strong>
@foreach($events[$d->toDateString()] ?? [] as [$kind,$title,$link])<a href="{{ $link }}">{{ $kind }} · {{ $title }}</a>@endforeach
</div>
@endfor
</div>
</section>
@endsection
