@extends('web.shell')
@section('content')
<article class="wrap block detail">
<div class="eyebrow">{{ $kind==='work' && $entry->concept?'نمونه مفهومی':(App\Models\Content::KINDS[$kind]??'بستا') }}
@if(in_array($kind,['article','news'])) · {{ App\Support\Dates::fa($entry->published_at??$entry->created_at) }} @endif</div>
<h1>{{ $entry->title }}</h1><p class="lead">{{ $entry->summary }}</p>
@include('web.picture',['item'=>$entry])
<div class="prose">
@foreach(preg_split('/\R\s*\R/u',trim($entry->body??'')) as $p)
@if(str_starts_with($p,'## '))<h2>{{ substr($p,3) }}</h2>
@elseif(str_starts_with($p,'https://') && filter_var($p,FILTER_VALIDATE_URL))<a href="{{ $p }}" rel="noreferrer">{{ $p }}</a>
@else<p>{{ $p }}</p>@endif
@endforeach
@if($kind==='news' && $entry->link)<a class="link" href="{{ $entry->link }}" rel="noreferrer">منبع خبر <svg><use href="#arrow"/></svg></a>@endif
</div>
<div class="actions"><a class="pill gold" href="/start-a-project{{ $service?'?service='.$service->slug:'' }}">{{ $service?'شروع پروژه‌ٔ '.$service->title:'ثبت درخواست پروژه' }} <svg><use href="#arrow"/></svg></a><a class="link" href="/consultation">مشاوره با بستا</a></div>
@if($related->isNotEmpty())<aside><h2>{{ $kind==='service'?'نمونه‌های مرتبط':($kind==='work'?'خدمات مرتبط':'بیشتر بخوانید') }}</h2>
@foreach($related as $row)<a class="line" href="{{ $row->path().($kind==='service'?'?service='.$entry->slug:'') }}"><span>{{ $row->title }} {{ $row->kind==='work' && $row->concept?' · نمونه مفهومی':'' }}</span><svg><use href="#arrow"/></svg></a>@endforeach</aside>@endif
</article>
@endsection
