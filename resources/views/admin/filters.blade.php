<form class="card">
<div class="actions">
<label>جست‌وجو<input name="q" value="{{ request('q') }}" maxlength="100" placeholder="عبارت جست‌وجو"></label>
@foreach($options ?? [] as $key=>[$label,$choices])
<label>{{ $label }}<select name="{{ $key }}"><option value="">همه</option>@foreach($choices as $value=>$text)<option value="{{ $value }}" @selected(request($key)==$value)>{{ $text }}</option>@endforeach</select></label>
@endforeach
@if(!empty($report))
@can('owner')
<label>مسئول<select name="assignee_id"><option value="">همه</option>
@foreach($people as $person)<option value="{{ $person->id }}" @selected(request('assignee_id')==$person->id)>{{ $person->name }}</option>@endforeach
</select></label>
@endcan
<label>ثبت از<input name="from" dir="ltr" placeholder="1405/01/01" value="{{ request('from') }}"></label>
<label>ثبت تا<input name="to" dir="ltr" placeholder="1405/12/29" value="{{ request('to') }}"></label>
@endif
</div>
<div class="actions">
@if(in_array($report ?? '',['briefs','opportunities','tasks']))
<label><input name="due" type="checkbox" value="1" @checked(request()->boolean('due'))> سررسیده تا امروز</label>
@endif
@if(in_array($report ?? '',['briefs','opportunities']))
@can('owner')<label><input name="unassigned" type="checkbox" value="1" @checked(request()->boolean('unassigned'))> بدون مسئول</label>@endcan
@endif
<button class="primary">اعمال فیلتر</button>
<a class="btn" href="{{ url()->current() }}">حذف فیلترها</a>
@if(!empty($report))
<a class="btn" href="{{ route('admin.export',['report'=>$report]+request()->except('page')) }}">خروجی CSV</a>
@endif
</div>
</form>
