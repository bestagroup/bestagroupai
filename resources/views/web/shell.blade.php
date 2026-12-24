@php
$menu=App\Models\Content::live()->where('kind','menu')->orderBy('position')->orderBy('id')->get(['title','link']);
$contact=cache()->remember('studio.contact',300,fn()=>App\Models\Setting::first());
$heading=$title??($entry->meta_title??$entry->title??'بستا گروپ');
$desc=$description??($entry->meta_description??$entry->summary??'گروه تخصصی طراحی گرافیک، توسعه نرم‌افزار و هوش مصنوعی بستا');
$poster=asset($image??($entry??null)?->media?->path??'assets/images/hero.webp');
$canonical=url()->current();
if(isset($items)){
    $params=array_filter(['category'=>$category??null,'page'=>$items->currentPage()>1?$items->currentPage():null]);
    if($params)$canonical.='?'.http_build_query($params);
}
$schema=['@context'=>'https://schema.org','@type'=>match($entry->kind??''){'article'=>'Article','news'=>'NewsArticle','service'=>'Service','work'=>'CreativeWork',default=>request()->is('/')?'WebSite':'WebPage'},'name'=>$heading,'url'=>$canonical,'description'=>$desc,'image'=>$poster];
if(in_array($schema['@type'],['Article','NewsArticle']))$schema+=['headline'=>$entry->title,'datePublished'=>($entry->published_at??$entry->created_at)->toAtomString(),'dateModified'=>$entry->updated_at->toAtomString(),'author'=>['@type'=>'Organization','name'=>'BESTA GROUP','url'=>url('/')]];
if(request()->is('/'))$schema['publisher']=['@type'=>'Organization','name'=>'BESTA GROUP','logo'=>asset('assets/logo.webp'),'url'=>url('/')];
@endphp
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $heading }}</title><meta name="description" content="{{ $desc }}">
<meta name="theme-color" content="#101011"><link rel="canonical" href="{{ $canonical }}">
<meta property="og:locale" content="fa_IR"><meta property="og:site_name" content="BESTA GROUP">
<meta property="og:title" content="{{ $heading }}"><meta property="og:description" content="{{ $desc }}">
<meta property="og:type" content="{{ ($entry->kind??'')==='article'?'article':'website' }}">
<meta property="og:url" content="{{ $canonical }}"><meta property="og:image" content="{{ $poster }}">
<script type="application/ld+json">{!! json_encode($schema,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
<link rel="preload" href="/assets/fonts/fa.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/fonts/type.css">
@vite(['resources/css/studio.css','resources/js/studio.js'])
</head>
<body class="{{ request()->is('/')?'home':'inner' }}">
<a class="skip" href="#main">رفتن به محتوای اصلی</a>
<svg style="position:absolute;width:0;height:0" aria-hidden="true"><defs>
<symbol id="arrow" viewBox="0 0 24 24"><path d="M19 19 5 5m0 14V5h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="left" viewBox="0 0 24 24"><path d="M20 12H4m7 7-7-7 7-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
</defs></svg>
<header class="float">
<a href="/" class="brand"><img src="/assets/logo.webp" alt="بستا گروپ | صفحه اصلی" width="300" height="109"></a>
<nav id="menu" aria-label="ناوبری اصلی">
@foreach($menu as $row)<a href="{{ $row->link }}" @if(request()->is(trim($row->link,'/'),trim($row->link,'/').'/*')) aria-current="page" @endif>{{ $row->title }}</a>@endforeach
</nav>
<div class="tools"><a class="pill nav-cta" href="/start-a-project">شروع پروژه <svg><use href="#arrow"/></svg></a>
<button id="burger" aria-controls="menu" aria-expanded="false" aria-label="فهرست"><i></i><i></i></button></div>
</header>
<main id="main">@yield('content')</main>
<footer><div class="wrap">
<div class="foot-grid">
<div><a href="/"><img src="/assets/logo.webp" alt="بستا گروپ" width="150" height="55"></a><p>طراحی گرافیک، توسعه نرم‌افزار و هوش مصنوعی</p>
@if($contact?->phone)<a dir="ltr" href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>@endif
@if($contact?->email)<a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>@endif
@if($contact?->address)<p>{{ $contact->address }}</p>@endif</div>
<div><strong>بستا گروپ</strong><a href="/about">درباره بستا</a><a href="/team">تیم انسان و هوش مصنوعی</a><a href="/process">فرایند همکاری</a><a href="/news">اخبار و اطلاعیه‌ها</a></div>
<div><strong>همکاری</strong><a href="/services">همه خدمات</a><a href="/portfolio">نمونه‌کارها</a><a href="/articles">مقالات تخصصی</a><a href="/faq">پرسش‌های متداول</a></div>
<div><strong>ارتباط با ما</strong><a href="/consultation">درخواست مشاوره</a><a href="/contact">ارسال پیام</a><a class="gold-link" href="/start-a-project">ثبت درخواست پروژه <svg><use href="#arrow"/></svg></a></div>
</div>
<div class="bottom"><a href="/privacy">حریم خصوصی</a><a href="/terms">شرایط استفاده</a><span dir="ltr">© BESTA GROUP</span></div>
</div></footer>
</body></html>
