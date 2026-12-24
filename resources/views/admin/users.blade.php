@extends('admin.layout')
@section('title','حساب‌های کاربری')
@section('content')
@isset($users)
<section class="card">
<div class="table-wrap"><table><thead><tr><th>نام</th><th>ایمیل</th><th>نقش</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
@foreach($users as $account)
<tr><td>{{ $account->name }}</td><td><bdi>{{ $account->email }}</bdi></td><td>{{ \App\Models\User::ROLES[$account->role] }}</td><td>{{ $account->active ? 'فعال' : 'غیرفعال' }}</td><td><a href="{{ route('admin.users.edit',$account) }}">ویرایش</a></td></tr>
@endforeach
</tbody></table></div>
@include('admin.pages',['p'=>$users])
</section>
@endisset
<form class="card stack" action="{{ isset($person) ? route('admin.users.update',$person) : route('admin.users.store') }}" method="post">
@csrf
@isset($person) @method('PUT') @endisset
<h2>{{ isset($person) ? 'ویرایش حساب' : 'ایجاد حساب' }}</h2>
<div class="grid">
<label>نام<input required name="name" maxlength="120" value="{{ old('name',$person->name ?? '') }}"></label>
<label>ایمیل<input name="email" type="email" autocomplete="off" dir="ltr" required value="{{ old('email',$person->email ?? '') }}"></label>
<label>نقش<select name="role" required><option value="">انتخاب کنید</option>@foreach(\App\Models\User::ROLES as $key=>$label)<option value="{{ $key }}" @selected(old('role',$person->role ?? '')===$key)>{{ $label }}</option>@endforeach</select></label>
<label>وضعیت<select name="active"><option value="1">فعال</option><option value="0" @selected(!old('active',$person->active ?? true))>غیرفعال</option></select></label>
<label>رمز تازه، حداقل ۱۲ نویسه @isset($person)(اختیاری)@endisset<input type="password" name="password" autocomplete="new-password" minlength="12" @required(!isset($person))></label>
<label>تکرار رمز تازه<input type="password" name="password_confirmation" autocomplete="new-password" @required(!isset($person))></label>
<label>رمز فعلی شما برای تأیید<input type="password" name="current_password" required autocomplete="current-password"></label>
</div>
<div class="actions"><button class="primary">ذخیره حساب</button>@isset($person)<a href="{{ route('admin.users') }}">بازگشت</a>@endisset</div>
</form>
@endsection
