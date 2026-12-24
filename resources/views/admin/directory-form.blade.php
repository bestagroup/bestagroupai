@php($collection = $org ? 'organizations' : 'customers')
<form class="stack" action="{{ $record ? route('admin.'.$collection.'.update',$record) : route('admin.'.$collection.'.store') }}" method="post">
@csrf
@if($record) @method('PUT') @endif
<div class="grid">
<label>نام<input required name="name" value="{{ old('name',$record?->name) }}" maxlength="200"></label>
<label>تلفن<input name="phone" type="tel" dir="ltr" value="{{ old('phone',$record?->phone) }}" maxlength="40" @required(!$org)></label>
@if($org)
<label>حوزه فعالیت<input name="industry" value="{{ old('industry',$record?->industry) }}"></label>
<label>نشانی<textarea name="address">{{ old('address',$record?->address) }}</textarea></label>
@else
<label>ایمیل<input type="email" name="email" dir="ltr" value="{{ old('email',$record?->email) }}"></label>
<label>شماره سازمان، اختیاری<input type="number" min="1" name="organization_id" value="{{ old('organization_id',$record?->organization_id ?? request('organization')) }}"></label>
@endif
</div>
<div class="actions"><button class="primary">ذخیره پرونده</button></div>
</form>
