<form class="stack" method="post" action="{{ $work ? route('admin.projects.update',$work) : ($source ? route('admin.opportunities.convert',$source) : route('admin.projects.store')) }}">
@csrf
@if($work) @method('PUT') @endif
<div class="grid">
<label>عنوان پروژه<input name="title" value="{{ old('title',$work?->title ?? $source?->title) }}" required maxlength="180"></label>
@if(!$work && !$source)<label>شماره پرونده مشتری<input type="number" min="1" name="customer_id" value="{{ old('customer_id',request('customer')) }}" required></label>@endif
@if(auth()->user()->supervises() || $source)
<label>مسئول پروژه<select name="assignee_id" required><option value="">انتخاب مسئول</option>
@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected(old('assignee_id',$work?->assignee_id)==$manager->id)>{{ $manager->name }}</option>@endforeach
</select></label>
@endif
<label>تاریخ شروع شمسی<input name="starts_on" dir="ltr" placeholder="1405/01/01" value="{{ old('starts_on',\App\Support\Dates::fa($work?->starts_on ?? today())) }}" required></label>
<label>تاریخ پایان شمسی<input name="ends_on" dir="ltr" placeholder="1405/02/01" value="{{ old('ends_on',$work ? \App\Support\Dates::fa($work->ends_on) : '') }}" required></label>
@if($work)
<label>مرحله<select name="phase">
@foreach(\App\Models\Project::PHASES as $key=>$name)<option value="{{ $key }}" @selected(old('phase',$work->phase)===$key)>{{ $name }}</option>@endforeach
</select></label>
<label>وضعیت<select name="status">
@foreach(\App\Models\Project::STATUSES as $key=>$name)<option value="{{ $key }}" @selected(old('status',$work->status)===$key)>{{ $name }}</option>@endforeach
</select></label>
@endif
</div>
<label>دامنه کار و اقلام تحویلی<textarea name="scope" maxlength="6000">{{ old('scope',$work?->scope) }}</textarea></label>
<div class="actions"><button class="primary">{{ $source ? 'تبدیل به پروژه' : 'ذخیره پروژه' }}</button></div>
</form>
