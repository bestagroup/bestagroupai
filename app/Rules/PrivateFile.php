<?php
namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

final class PrivateFile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if(!$value instanceof UploadedFile || !$value->isValid()){
            $fail('بارگذاری فایل کامل نشد.');
            return;
        }
        $file=$value->getRealPath();
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($file);
        $extension=strtolower($value->getClientOriginalExtension());
        $valid=match($mime){
            'application/pdf'=>$extension==='pdf' && file_get_contents($file,false,null,0,5)==='%PDF-',
            'image/png'=>$extension==='png' && @getimagesize($file)!==false,
            'image/jpeg'=>in_array($extension,['jpg','jpeg'],true) && @getimagesize($file)!==false,
            default=>false
        };
        if(!$valid)$fail('محتوا و پسوند فایل پیوست باید با قالب PDF، PNG یا JPEG مطابق باشند.');
    }
}
