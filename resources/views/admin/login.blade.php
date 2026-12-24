<!doctype html>
<html lang="fa" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>ورود به پنل | بستا</title>
<link rel="stylesheet" href="/panel/panel.css">
</head><body class="login">
<main class="card">
<img src="/assets/logo.webp" alt="بستا">
<h1>ورود به میز کار بستا</h1>
<p class="muted">ویژه اعضای تیم</p>
@include('admin.flash')
<form class="stack" action="{{ route('admin.login') }}" method="post">
@csrf
<label>ایمیل<input type="email" name="email" dir="ltr" autocomplete="username" value="{{ old('email') }}" maxlength="190" required></label>
<label>رمز عبور<input type="password" dir="ltr" name="password" autocomplete="current-password" maxlength="255" required></label>
<button class="primary">ورود به پنل</button>
<a href="/">بازگشت به سایت</a>
</form>
</main></body></html>
