@if(session('success') || session('status'))
<div role="status" class="notice">{{ session('success') ?: session('status') }}</div>
@endif
@if($errors->any())
<div class="alert" role="alert">
<strong>لطفاً موارد زیر را بررسی کنید</strong>
<ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
</div>
@endif
