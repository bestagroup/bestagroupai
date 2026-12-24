<?php
namespace App\Http\Requests;

use App\Models\Content;
use App\Support\Dates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BriefRequest extends FormRequest
{
    public const QUESTIONS=[
        'business'=>'حوزه فعالیت و معرفی کسب‌وکار','goal'=>'هدف پروژه','audience'=>'مخاطبان هدف',
        'references'=>'رقبا و نمونه‌های مورد علاقه','visual'=>'سبک، رنگ و نیازهای بصری',
        'brand'=>'لوگو و هویت بصری موجود','features'=>'امکانات و نیازهای عملکردی',
        'systems'=>'اتصال به سامانه‌ها و سرویس‌ها','data'=>'منابع داده و محدودیت‌های دسترسی',
        'human'=>'نقاط نیازمند تأیید انسان','formats'=>'محل استفاده و قالب فایل‌های موردنیاز',
    ];
    public const FIELDS=[
        'design'=>['visual','brand','formats'],
        'software'=>['features','systems','visual','brand'],
        'ai'=>['features','systems','data','human'],
    ];
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        foreach(['phone','budget'] as $key){
            if(is_string($this->input($key))) $this->merge([$key=>Dates::digits($this->input($key))]);
        }
    }

    public function rules(): array
    {
        $project=$this->input('kind')==='project';
        $group=is_string($this->service) ? Content::live()->where('kind','service')->where('slug',$this->service)->value('group') : null;
        $rules=[
            'token'=>['required','uuid'], 'kind'=>['required',Rule::in(['project','consultation','contact'])],
            'name'=>'required|string|max:120','company'=>'nullable|string|max:160',
            'phone'=>['required','string','regex:/^\+?[0-9]{8,15}$/D'],'email'=>'nullable|email:rfc|max:190',
            'service'=>[$project?'required':'nullable','string','max:120',Rule::in(Content::live()->where('kind','service')->pluck('slug'))],
            'details'=>[$project?'nullable':'required','string','max:4000'],
            'consent'=>'required|accepted','trap'=>'prohibited',
        ];
        if(!$project) return $rules+['files'=>'missing'];
        $rules+=[
            'budget'=>['nullable','string','regex:/^(0|[1-9][0-9]{0,23})$/D'],'timeline'=>'nullable|string|max:120',
            'files'=>'sometimes|array|list|max:3','files.*'=>['bail','file','max:3072','mimes:pdf,jpg,jpeg,png','extensions:pdf,jpg,jpeg,png',new \App\Rules\PrivateFile],
        ];
        $allowed=['business','goal','audience','references',...(self::FIELDS[$group]??[])];
        foreach($allowed as $key){
            $rules[$key]=[in_array($key,['business','goal','audience',self::FIELDS[$group][0]??null],true)?'required':'nullable','string','max:2000'];
        }
        return $rules;
    }

    public function messages():array
    {
        return [
            'required'=>'تکمیل «:attribute» لازم است.', 'max'=>'مقدار «:attribute» بیش از حد مجاز است.',
            'email'=>'نشانی ایمیل معتبر نیست.','consent.accepted'=>'رضایت شما برای ثبت درخواست لازم است.',
            'phone.regex'=>'شماره تماس باید ۸ تا ۱۵ رقم و بدون فاصله باشد.',
            'budget.regex'=>'بودجه باید عدد صحیح ریالی و حداکثر ۲۴ رقم باشد.',
            'service.in'=>'خدمت انتخابی در دسترس نیست.', 'files.max'=>'حداکثر سه پیوست مجاز است.',
            'files.*.*'=>'فقط PDF، PNG و JPEG تا سقف ۳ مگابایت برای هر پیوست پذیرفته می‌شود.',
            'token.uuid'=>'فرم معتبر نیست. صفحه را دوباره باز کنید.',
        ];
    }
    public function attributes(): array
    {
        return self::QUESTIONS+['name'=>'نام','phone'=>'تلفن','service'=>'خدمت','details'=>'پیام','consent'=>'رضایت'];
    }
}
