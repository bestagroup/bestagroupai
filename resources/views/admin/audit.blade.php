@extends('admin.layout')
@section('title','رویدادها')
@section('content')
<form class="card actions">
<label>رویداد<input name="q" value="{{ request('q') }}"></label>
<label>کاربر<select name="actor"><option value="">همه</option>@foreach($people as $person)<option value="{{ $person->id }}" @selected(request('actor')==$person->id)>{{ $person->name }}</option>@endforeach</select></label>
<button>اعمال فیلتر</button>
</form>
<section class="card">
@include('admin.history',['events'=>$entries])
@include('admin.pages',['p'=>$entries])
</section>
@endsection
