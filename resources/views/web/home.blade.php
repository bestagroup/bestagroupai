@extends('web.shell')
@section('content')
@php($hero=$sections->get('hero'))
@if($hero)<section class="hero">
<div class="hero-in wrap">
<div class="pitch">
<div class="kicker"><i></i> استودیو طراحی و توسعه بستا</div>
<h1>@if(!$hero || $hero->title==='بستا، آژانسی هوشمند برای طراحی ایده‌های شما')بستا، آژانسی هوشمند<br> برای طراحی <em>ایده‌های شما</em>@else{{ $hero->title }}@endif</h1>
<p>{{ $hero?->summary }}</p>
<div class="actions"><a class="pill gold" href="/start-a-project">شروع پروژه <svg><use href="#arrow"/></svg></a>
<a class="pill outline" href="/portfolio">مشاهده نمونه‌کارها <svg><use href="#left"/></svg></a></div>
</div>
<div class="sculpture">
@if($hero?->media)<img src="{{ asset($hero->media->path) }}" alt="{{ $hero->media->alt }}" fetchpriority="high">
@else
<picture><source media="(max-width:760px)" srcset="/assets/images/hero-sm.webp"><img src="/assets/images/hero.webp" alt="برداشت سه‌بعدی از نشان بستا با شیشه شفاف و لبه‌های فلزی طلایی" width="1536" height="1024" fetchpriority="high"></picture>
<button hidden id="inspect" aria-pressed="false" aria-label="نمای سه‌بعدی تعاملی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m12 2 9 5v10l-9 5-9-5V7zM3 7l9 5 9-5M12 12v10"/></svg><span>نمای سه‌بعدی</span></button>
@endif
</div>
</div>
<div class="wrap hero-foot"><a href="#expertise"><span>↓</span> کشف خدمات</a><div></div><b dir="ltr">DESIGN &nbsp; / &nbsp; SOFTWARE &nbsp; / &nbsp; AI</b></div>
</section>@endif
@if($sections->has('services'))
<section id="expertise" class="block wrap" @if(!$hero) style="padding-top:170px" @endif>
@if(!$hero)<h1>بستا گروپ</h1>@endif
<div class="section-top"><div><div class="eyebrow">حوزه‌های فعالیت</div><h2>{{ $sections['services']->title }}</h2></div><a class="link" href="/services">همه خدمات <svg><use href="#left"/></svg></a></div>
<div class="specialties">
@foreach(App\Models\Content::GROUPS as $group=>$label)
@php($list=$services->get($group,collect()))
<section class="discipline">
<div class="discipline-h"><span dir="ltr">{{ ['design'=>'01 / DESIGN','software'=>'02 / SOFTWARE','ai'=>'03 / AI'][$group] }}</span>
<svg viewBox="0 0 56 56" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
@if($group==='design')<path d="m6 45 12-29L47 7 38 36 9 48zM8 46l17-17M33 8l15 15"/><circle cx="28" cy="26" r="5"/>
@elseif($group==='software')<path d="m18 13-14 15 14 15m20-30 14 15-14 15M33 6 23 50"/>
@else @foreach([0,60,120] as $a)<ellipse cx="28" cy="28" rx="25" ry="10" transform="rotate({{$a}} 28 28)"/>@endforeach<circle cx="28" cy="28" r="3" fill="currentColor"/>@endif</svg></div>
<h3>{{ $label }}</h3>
@foreach($list as $item)<a href="{{ $item->path() }}">{{ $item->title }}<svg><use href="#arrow"/></svg></a>@endforeach
</section>@endforeach
</div>
</section>@endif
@if($sections->has('work') && $works->count())
<section class="showroom" id="work"><div class="block wrap">
<div class="section-top"><div><div class="eyebrow">نمونه‌کارهای منتخب</div><h2>{{ $sections['work']->title }}</h2></div><a class="link" href="/portfolio">همه نمونه‌ها <svg><use href="#left"/></svg></a></div>
<div class="stories">
@foreach($works as $work)
<a href="{{ $work->path() }}" class="story">@include('web.picture',['item'=>$work])
<div class="story-info"><div><small>{{ $work->concept?'نمونه مفهومی':'پروژه' }} · {{ App\Models\Content::GROUPS[$work->group]??'' }}</small><h3>{{ $work->title }}</h3></div><svg><use href="#arrow"/></svg></div><p>{{ $work->summary }}</p></a>
@endforeach
</div></div></section>@endif
<section class="wrap collaboration block">
<div><div class="eyebrow">استودیوی بستا</div><h2>همکاری انسان و<br>هوش مصنوعی</h2></div>
<div><p>متخصصان ما مسئله را با شما تعریف می‌کنند. عامل‌های هوش مصنوعی در تحقیق، ساخت نمونه و آزمون همراه تیم‌اند. تصمیم‌های طراحی و بازبینی نهایی بر عهدهٔ انسان است.</p>
<div class="actions"><a href="/team" class="link">آشنایی با تیم <svg><use href="#left"/></svg></a><a href="/process" class="link">فرایند همکاری <svg><use href="#left"/></svg></a></div></div>
</section>
@if($sections->has('journal') && $articles->isNotEmpty())
<section class="wrap block journal"><div class="section-top"><div><div class="eyebrow">تازه‌های طراحی و فناوری</div><h2>{{ $sections['journal']->title }}</h2></div><a class="link" href="/articles">همه مقالات <svg><use href="#left"/></svg></a></div>
@foreach($articles as $item)@include('web.row')@endforeach
@if($news)<a class="line" href="{{ $news->path() }}">تازه‌ترین خبر · {{ $news->title }}</a>@endif</section>@endif
@if($sections->has('invite'))<section class="invite wrap"><h2>{{ $sections['invite']->title }}</h2><p>{{ $sections['invite']->summary }}</p><div class="actions"><a href="/consultation" class="pill gold">درخواست مشاوره <svg><use href="#arrow"/></svg></a><a class="link" href="/contact">تماس با ما</a></div></section>@endif
@endsection
