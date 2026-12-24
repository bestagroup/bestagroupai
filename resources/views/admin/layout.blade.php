<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title','میز کار') | بستا</title>
<link rel="preload" href="/assets/fonts/fa.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/panel/panel.css">
@stack('styles')
</head>
<body>
<a class="skip" href="#main">رفتن به محتوای اصلی</a>
<div class="shell">
<aside class="rail">
<a href="/admin" class="brand"><img src="/assets/logo.webp" alt="بستا"><span>میز کار بستا</span></a>
@php
$nav = [['admin.dashboard','نمای کلی','M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z']];
if (auth()->user()->can('sales')) {
    $nav[]=['admin.briefs','درخواست‌ها','M5 4h14v17H5z M8 8h8 M8 12h8 M8 16h4'];
    $nav[]=['admin.opportunities','فرصت‌های فروش','M4 20V4 M4 20h17 M8 15l4-5 3 2 6-7 M16 5h5v5'];
}
if (auth()->user()->can('crm')) {
    $nav[]=['admin.customers','مشتریان','M8 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8 M2 21v-2a6 6 0 0 1 12 0v2 M16 4q6 4 0 7 M17 14q5 1 5 7'];
    $nav[]=['admin.organizations','سازمان‌ها','M3 21h18 M5 21V3h10v18 M15 9h5v12 M8 7h3 M8 11h3 M8 15h3'];
}
if (auth()->user()->can('projects')) {
    $nav[]=['admin.projects','پروژه‌ها','M3 5h7l2 3h9v12H3z M3 11h18'];
    $nav[]=['admin.tasks','وظایف','M4 4h16v16H4z M8 12l3 3 5-6'];
}
if (auth()->user()->can('crm')) {
    $nav[]=['admin.calendar','تقویم','M3 6h18v15H3z M3 11h18 M7 3v5 M17 3v5'];
    $nav[]=['admin.reports','گزارش‌ها','M4 20V11h4v9z M11 20V3h4v17z M18 20V8h3v12z'];
}
if (auth()->user()->can('cms')) {
    $nav[]=['/admin/content','مدیریت محتوا','M3 20l5-1L21 6l-4-4L4 15z M13 6l4 4'];
}
if (auth()->user()->can('owner')) {
    $nav[]=['admin.users','حساب‌های کاربری','M9 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8 M2 21a7 7 0 0 1 14 0 M19 6v6 M16 9h6'];
    $nav[]=['admin.audit','رویدادها','M3 12a9 9 0 1 0 3-7L3 8 M3 3v5h5 M12 7v5l3 2'];
}
@endphp
<nav aria-label="مدیریت">
@foreach($nav as [$key,$label,$path])
@php
$isPath = str_starts_with($key,'/');
$current = $isPath ? request()->is('admin/content*') : request()->routeIs($key,$key.'.*');
@endphp
<a href="{{ $isPath ? $key : route($key) }}" @if($current) aria-current="page" @endif>
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>{{ $label }}</a>
@endforeach
</nav>
<div class="account">
<strong>{{ auth()->user()->name }}</strong>
<small>{{ \App\Models\User::ROLES[auth()->user()->role] ?? '' }}</small>
<form action="{{ route('admin.logout') }}" method="post">@csrf<button class="subtle">خروج از حساب</button></form>
</div>
</aside>
<main id="main">
<header class="page-head row">
<div><small>بستا / پنل مدیریت</small><h1>@yield('title','میز کار')</h1></div>
<div class="actions"><bdi class="date">{{ \App\Support\Dates::fa(today()) }}</bdi><a href="/" class="btn">مشاهده سایت ↗</a></div>
</header>
@include('admin.flash')
<div class="stack">@yield('content')</div>
</main>
</div>
@stack('scripts')
</body>
</html>
