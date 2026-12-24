@extends('web.shell')
@section('content')
<section class="wrap block">
<div class="eyebrow">بستا گروپ</div><h1>{{ $title }}</h1><p class="lead">{{ $description }}</p>
@if($categories->count())<nav class="tabs" aria-label="دسته‌بندی"><a href="/{{ $path }}" @if(!$category) aria-current="page" @endif>همه</a>
@foreach($categories as $c)<a href="/{{ $path }}?category={{ $c->slug }}" @if($category===$c->slug) aria-current="page" @endif>{{ $c->title }}</a>@endforeach</nav>@endif
<div class="{{ $kind==='work'?'stories':'entries' }}">
@forelse($items as $item)
@if($kind==='faq')<details><summary>{{ $item->title }}</summary><p>{{ $item->body?:$item->summary }}</p></details>
@elseif($kind==='work')<a class="story" href="{{ $item->path() }}">@include('web.picture')<div class="story-info"><div><small>{{ $item->concept?'نمونه مفهومی':'پروژه' }}</small><h2>{{ $item->title }}</h2></div><svg><use href="#arrow"/></svg></div><p>{{ $item->summary }}</p></a>
@else<a class="line" href="{{ $item->path() }}"><div><small>{{ $item->category?->title??App\Models\Content::GROUPS[$item->group]??'بستا' }}</small><h2>{{ $item->title }}</h2><p>{{ $item->summary }}</p></div><svg><use href="#arrow"/></svg></a>@endif
@empty<p>{{ $kind==='news'?'هنوز خبری منتشر نشده است. اطلاعیه‌های رسمی بستا را در این صفحه دنبال کنید.':'موردی برای نمایش وجود ندارد.' }}</p>
@endforelse
</div><div class="actions">
@if($items->previousPageUrl())<a class="link" href="{{ $items->previousPageUrl() }}">صفحه قبل</a>@endif
@if($items->nextPageUrl())<a class="link" href="{{ $items->nextPageUrl() }}">صفحه بعد</a>@endif
<a class="pill gold" href="/consultation">درخواست مشاوره <svg><use href="#arrow"/></svg></a></div>
</section>
@endsection
