<!doctype html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>{{ $text }} | بستا</title><link rel="stylesheet" href="/assets/fonts/type.css">
<style>body{margin:0;min-height:100svh;display:grid;place-items:center;background:#101011;color:#f5f4ed;text-align:center;font:16px/1.9 Besta,Tahoma,sans-serif}main{max-width:640px;padding:8vw}img{margin:auto;display:block}strong{font:500 clamp(54px,11vw,120px)/1.6 Arial;color:#dfc078;display:block}h1{font-size:clamp(23px,3vw,34px);line-height:1.55}p{color:#d2d0c8}a{display:inline-block;margin:1.5rem .3rem 0;padding:10px 24px;color:#151515;background:#e2c57a;border-radius:14px;text-decoration:none}</style>
</head><body><main><img src="/assets/logo.webp" alt="بستا گروپ" width="146"><strong>{{ $number }}</strong><h1>{{ $text }}</h1>
<p>{{ match($number){404=>'ممکن است نشانی تغییر کرده باشد. خدمات و نمونه‌کارها را در صفحه اصلی پیدا می‌کنید.',409=>'برای ثبت درخواست مستقل، فرم تازه‌ای باز کنید.',419=>'فرم را از ابتدا باز کنید و اطلاعات را دوباره بررسی کنید.',403=>'برای بررسی سطح دسترسی با مدیر سامانه تماس بگیرید.',413=>'حداکثر ۳ فایل، هرکدام تا ۳ مگابایت قابل ارسال است.',500,503,429=>'لطفاً کمی بعد دوباره تلاش کنید.',default=>'لطفاً نشانی یا اطلاعات فرم را بررسی کنید.'} }}</p>
<a href="/">صفحه اصلی</a>@if(in_array($number,[409,413,419,422]))<a href="/start-a-project">فرم تازه</a>@endif</main></body></html>
