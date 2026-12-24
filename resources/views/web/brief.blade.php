@extends('web.shell',['title'=>$entry?->meta_title??'درخواست پروژه | بستا گروپ'])
@section('content')
@php
$project=$kind==='project';
$steps=['انتخاب خدمت','درباره کسب‌وکار','نیازهای پروژه','زمان و تماس','بازبینی'];
$labels=App\Http\Requests\BriefRequest::QUESTIONS;
@endphp
<div class="block wrap brief-grid">
<aside>
<div class="eyebrow">{{ $project?'شروع همکاری':'ارتباط با بستا' }}</div>
<h1>{{ $entry?->title??'درخواست پروژه' }}</h1>
<p>{{ $entry?->summary??'از نیازتان بگویید تا مسیر طراحی و اجرا را متناسب با پروژه شما پیشنهاد کنیم.' }}</p>
@if($project)
<ol class="tracker" hidden>@foreach($steps as $step)<li><b>{{ ['۱','۲','۳','۴','۵'][$loop->index] }}</b><span>{{ $step }}</span></li>@endforeach</ol>
<a class="link help" href="/consultation">نیاز به راهنمایی دارید؟</a>
@else
@if($entry?->body)<div class="explain">{{ str_replace('## ','',$entry->body) }}</div>@endif
@php($info=App\Models\Setting::first())
@if($info?->phone)<a class="link" dir="ltr" href="tel:{{ $info->phone }}">{{ $info->phone }}</a>@endif
@if($info?->email)<a class="link" href="mailto:{{ $info->email }}">{{ $info->email }}</a>@endif
@if($info?->address)<p>{{ $info->address }}</p>@endif
@endif
</aside>
<form id="request" class="sheet" method="post" action="/requests" enctype="multipart/form-data">
@csrf<input type="hidden" name="token" value="{{ old('token',$token) }}"><input type="hidden" name="kind" value="{{ $kind }}">
<label hidden>این کادر را خالی بگذارید<input type="text" name="trap" tabindex="-1" autocomplete="off"></label>
@if($errors->any())<div class="invalid" role="alert" data-invalid="{{ implode(',',array_keys($errors->messages())) }}">
<strong>لطفاً موارد زیر را بررسی کنید</strong>@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
@if($project)<p>در صورت داشتن پیوست، فایل‌ها را مجدداً انتخاب کنید.</p>@endif</div>@endif
@if($project)
<fieldset><legend tabindex="-1">چه خدمتی نیاز دارید؟</legend>
@foreach(App\Models\Content::GROUPS as $group=>$label)
<div class="choices"><h3>{{ $label }}</h3>
@foreach($services->where('group',$group) as $option)
<label><input required type="radio" name="service" data-group="{{ $group }}" value="{{ $option->slug }}" @checked(old('service',$selected)===$option->slug)><span>{{ $option->title }}</span></label>
@endforeach</div>@endforeach
</fieldset>
<fieldset><legend tabindex="-1">کسب‌وکار شما</legend>
<label>نام سازمان یا برند<input name="company" maxlength="160" value="{{ old('company') }}"></label>
@foreach(['business','goal','audience','references'] as $key)
<label>{{ $labels[$key] }} {{ $key==='references'?'':'*' }}<textarea rows="2" name="{{ $key }}" maxlength="2000" @required($key!=='references')>{{ old($key) }}</textarea></label>
@endforeach
</fieldset>
<fieldset><legend tabindex="-1">جزئیات مورد انتظار</legend>
<noscript><p>برای گرافیک، سبک و رنگ را بنویسید. برای نرم‌افزار یا هوش مصنوعی، امکانات مورد انتظار را وارد کنید. فقط پاسخ‌های مرتبط ذخیره خواهند شد.</p></noscript>
@foreach(['visual','brand','formats','features','systems','data','human'] as $key)
@php($groups=array_keys(array_filter(App\Http\Requests\BriefRequest::FIELDS,fn($fields)=>in_array($key,$fields,true))))
<label data-include="{{ implode(' ',$groups) }}">{{ $labels[$key] }} <span data-required></span><textarea rows="3" maxlength="2000" name="{{ $key }}">{{ old($key) }}</textarea></label>
@endforeach
<label>توضیحات تکمیلی<textarea name="details" maxlength="4000" rows="3">{{ old('details') }}</textarea></label>
<label>پیوست خصوصی<input name="files[]" type="file" multiple accept=".pdf,.png,.jpg,.jpeg"></label><small>حداکثر ۳ فایل PDF، JPEG یا PNG، هرکدام تا ۳ مگابایت. رمز یا اطلاعات حساس ارسال نکنید.</small>
</fieldset>
@endif
<fieldset><legend tabindex="-1">{{ $project?'زمان، بودجه و راه ارتباطی':'چطور با شما تماس بگیریم؟' }}</legend>
@if($project)
<div class="duo"><label>بودجه پیشنهادی (ریال)<input name="budget" inputmode="numeric" dir="ltr" maxlength="24" pattern="[0-9۰-۹٠-٩]+" value="{{ old('budget') }}"></label>
<label>زمان‌بندی مورد نظر<input name="timeline" maxlength="120" value="{{ old('timeline') }}"></label></div>
<small>اگر بودجه هنوز مشخص نیست، کادر مبلغ را خالی بگذارید.</small>
@else
<label>نام سازمان<input name="company" maxlength="160" value="{{ old('company') }}"></label>
<label>خدمت مورد نظر<select name="service"><option value="">هنوز مطمئن نیستم</option>@foreach($services as $option)<option value="{{ $option->slug }}" @selected(old('service',$selected)===$option->slug)>{{ $option->title }}</option>@endforeach</select></label>
@endif
<label>نام و نام خانوادگی *<input name="name" autocomplete="name" required maxlength="120" value="{{ old('name') }}"></label>
<div class="duo"><label>شماره تماس *<input type="tel" dir="ltr" name="phone" required autocomplete="tel" maxlength="16" pattern="\+?[0-9۰-۹٠-٩]{8,15}" value="{{ old('phone') }}"></label>
<label>ایمیل<input type="email" name="email" autocomplete="email" dir="ltr" maxlength="190" value="{{ old('email') }}"></label></div>
@if(!$project)<label>پیام شما *<textarea required name="details" maxlength="4000" rows="5">{{ old('details') }}</textarea></label>@endif
</fieldset>
<fieldset>@if($project)<legend tabindex="-1">پیش‌نمایش درخواست</legend><dl id="review"></dl>@endif
<label class="consent"><input type="checkbox" required name="consent" value="1"> <span>با ثبت اطلاعات برای بررسی و پیگیری درخواست مطابق <a href="/privacy" target="_blank" rel="noopener">حریم خصوصی</a> موافقم.</span></label>
</fieldset>
<div class="steps"><button hidden class="pill back" type="button">بازگشت</button>
<button hidden type="button" class="pill next">ادامه <svg><use href="#left"/></svg></button>
<button type="submit" class="pill submit">ثبت درخواست <svg><use href="#arrow"/></svg></button></div>
</form>
</div>
@endsection
