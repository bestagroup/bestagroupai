<?php
namespace App\Http\Requests;
use App\Models\Content;
use App\Support\Dates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\{Rule,ValidationException};
use Illuminate\Support\Facades\Gate;

final class ContentRequest extends FormRequest
{
    public function authorize(): bool {return Gate::allows('cms');}
    public function rules(): array
    {
        $entry=$this->route('entry');
        $kind=$entry?->kind ?? $this->input('kind');
        if(!is_string($kind))$kind='';
        $slug=Rule::unique('contents','slug')->where('kind',$kind);
        if($entry)$slug->ignore($entry);
        $category=Rule::exists('contents','id')->where('kind','category');
        return [
            'kind'=>['required',Rule::in($entry?[$entry->kind]:array_diff(array_keys(Content::KINDS),['section']))],
            'slug'=>['required','string','max:120','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug,
                $entry?->fixed ? Rule::in([$entry->slug]) : Rule::notIn($kind==='page'?Content::PAGES:[])],
            'title'=>'required|string|max:200','summary'=>'nullable|string|max:800','body'=>'nullable|string|max:50000',
            'meta_title'=>'nullable|string|max:160','meta_description'=>'nullable|string|max:250',
            'group'=>[in_array($kind,['work','service'],true)?'required':'nullable',Rule::in(array_keys(Content::GROUPS))],
            'link'=>[$kind==='menu'?'required':($kind==='news'?'required_if:status,published':'nullable'),'nullable','string','max:240',
                $kind==='news'?'url:https':'regex:~^/(?:[a-z0-9][a-z0-9/-]*)?$~D'],
            'concept'=>'sometimes|boolean','position'=>'required|integer|min:0|max:100000',
            'status'=>['required',Rule::in(['draft','published'])],
            'media_id'=>'nullable|integer|exists:media,id',
            'category_id'=>[in_array($kind,['service','work','article','news'],true)?'nullable':'prohibited','integer',$category],
            'day'=>'nullable|string|max:10','clock'=>'nullable|required_with:day|date_format:H:i',
        ];
    }
    public function messages(): array
    {
        return ['slug.unique'=>'این نامک در همین بخش استفاده شده است.','link.required_if'=>'برای انتشار خبر، پیوند منبع معتبر لازم است.',
            'link.regex'=>'مسیر داخلی منو باید با / شروع شود.','link.url'=>'نشانی منبع معتبر HTTPS لازم است.',
            'slug.regex'=>'نامک فقط شامل حروف کوچک انگلیسی، رقم و خط تیره است.','day.*'=>'تاریخ شمسی معتبر وارد کنید.',
            'clock.*'=>'زمان را به شکل ۱۴:۳۰ وارد کنید.','group.required'=>'خانواده خدمت را انتخاب کنید.'];
    }
    public function fields(): array
    {
        $data=$this->safe()->except(['day','clock']);
        if($this->filled('clock') && !$this->filled('day'))throw ValidationException::withMessages(['day'=>'تاریخ را نیز وارد کنید.']);
        try {
            $data['published_at']=$this->filled('day') ? Dates::gregorian($this->day).' '.$this->clock.':00' : null;
        }catch(\InvalidArgumentException){
            throw ValidationException::withMessages(['day'=>'تاریخ شمسی معتبر به شکل ۱۴۰۵/۱۰/۰۲ لازم است.']);
        }
        if($data['kind']==='work')$data['concept']=$this->boolean('concept');
        return $data;
    }
}
