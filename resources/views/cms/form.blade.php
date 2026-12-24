@extends('admin.layout')
@section('title',App\Models\Content::KINDS[$kind].' / '.($entry->exists?'ویرایش':'افزودن'))
@section('content')
<form method="post" class="card stack" action="/admin/content{{ $entry->exists?'/'.$entry->id:'' }}">@csrf
@if($entry->exists) @method('put') @endif
<input type="hidden" name="kind" value="{{ $kind }}">
<div class="grid grid-3">
<label>عنوان<input name="title" value="{{ old('title',$entry->title) }}" required maxlength="200"></label>
<label>نامک انگلیسی<input dir="ltr" name="slug" value="{{ old('slug',$entry->slug) }}" required @readonly($entry->fixed)></label>
<label>ترتیب نمایش<input type="number" min="0" name="position" value="{{ old('position',$entry->position) }}" required></label>
</div>
@if(in_array($kind,['menu','news']))
<label>{{ $kind==='menu'?'مسیر داخلی مانند /services':'پیوند منبع خبر با HTTPS' }}<input name="link" dir="ltr" value="{{ old('link',$entry->link) }}"></label>
@endif
@if(!in_array($kind,['category','menu']))
<label>خلاصه<textarea rows="3" name="summary">{{ old('summary',$entry->summary) }}</textarea></label>
@if($kind!=='section')<label>متن اصلی · برای عنوان فرعی از ## و یک فاصله در ابتدای بند استفاده کنید.<textarea name="body" rows="12">{{ old('body',$entry->body) }}</textarea></label>@endif
@endif
@if(in_array($kind,['service','work','article','news']))
<div class="grid">
<label>خانواده خدمت<select name="group"><option value="">انتخاب کنید</option>@foreach(App\Models\Content::GROUPS as $value=>$label)<option value="{{ $value }}" @selected(old('group',$entry->group)===$value)>{{ $label }}</option>@endforeach</select></label>
<label>دسته‌بندی<select name="category_id"><option value="">بدون دسته</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$entry->category_id)==$c->id)>{{ $c->title }}</option>@endforeach</select></label>
</div>@endif
@if($kind==='work')<label>نوع نمونه<select name="concept"><option value="1" @selected(old('concept',$entry->concept))>نمونه مفهومی</option><option value="0" @selected(!old('concept',$entry->concept))>پروژه واقعی با مجوز انتشار</option></select></label>@endif
@if(isset(App\Models\Content::PATHS[$kind]) || $entry->slug==='hero')
<label>تصویر شاخص · <a href="/admin/media" target="_blank" rel="noopener">کتابخانه رسانه</a><select name="media_id"><option value="">پیش‌فرض</option>@foreach($images as $img)<option value="{{ $img->id }}" @selected(old('media_id',$entry->media_id)==$img->id)>{{ $img->id }} · {{ $img->alt }}</option>@endforeach</select></label>
<label>عنوان موتور جست‌وجو<input name="meta_title" value="{{ old('meta_title',$entry->meta_title) }}"></label>
<label>توضیحات متا<textarea name="meta_description">{{ old('meta_description',$entry->meta_description) }}</textarea></label>
@endif
<div class="grid grid-3"><label>وضعیت<select name="status"><option value="draft">پیش‌نویس</option><option value="published" @selected(old('status',$entry->status)==='published')>انتشار</option></select></label>
<label>تاریخ شمسی · خالی برای انتشار فوری<input dir="ltr" placeholder="1405/10/02" name="day" value="{{ old('day',$entry->published_at?App\Support\Dates::fa($entry->published_at):'') }}"></label>
<label>ساعت تهران<input type="time" name="clock" value="{{ old('clock',$entry->published_at?->format('H:i')) }}"></label></div>
<div class="actions"><button type="submit" class="btn primary">ذخیره تغییرات</button><a class="btn" href="/admin/content?kind={{ $kind }}">انصراف</a></div>
</form>
@if($entry->exists && !$entry->fixed)<details class="card"><summary>حذف این مورد</summary><form method="post" action="/admin/content/{{ $entry->id }}">@csrf @method('delete')<button class="btn danger">تأیید حذف دائمی</button></form></details>@endif
@endsection
