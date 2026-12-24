<form class="stack" action="{{ $deal ? route('admin.opportunities.update',$deal) : route('admin.opportunities.store') }}" method="post">
@csrf
@if($deal) @method('PUT') @endif
<div class="grid">
<label>عنوان فرصت<input name="title" value="{{ old('title',$deal?->title) }}" required maxlength="180"></label>
@if($deal)
<label>مرحله فروش<select name="stage" required>
@foreach(\App\Models\Opportunity::STAGES as $key=>$name)
@if($key!=='converted')<option value="{{ $key }}" @selected(old('stage',$deal->stage)===$key)>{{ $name }}</option>@endif
@endforeach
</select></label>
@else
<label>شماره پرونده مشتری<input type="number" min="1" name="customer_id" value="{{ old('customer_id',request('customer')) }}" required></label>
@endif
@can('owner')
<label>مسئول پیگیری<select name="assignee_id"><option value="">بدون مسئول</option>
@foreach($people as $person)<option value="{{ $person->id }}" @selected(old('assignee_id',$deal?->assignee_id)==$person->id)>{{ $person->name }}</option>@endforeach
</select></label>
@endcan
<label>موعد پیگیری شمسی<input name="follow_up_on" dir="ltr" placeholder="1405/01/01" value="{{ old('follow_up_on',$deal?->follow_up_on ? \App\Support\Dates::fa($deal->follow_up_on) : '') }}"></label>
</div>
@if($deal)<label>دلیل عدم موفقیت، فقط برای مرحله ناموفق<textarea name="loss_reason">{{ old('loss_reason',$deal->loss_reason) }}</textarea></label>@endif
<div class="actions"><button class="primary">ذخیره فرصت</button></div>
</form>
