<?php
namespace App\Models;
use Illuminate\Database\Eloquent\{Builder,Model};

final class Content extends Model
{
    public const KINDS=['page'=>'صفحات','section'=>'بخش‌های خانه','service'=>'خدمات','work'=>'نمونه‌کارها','article'=>'مقاله‌ها','news'=>'اخبار','category'=>'دسته‌ها','menu'=>'منو','faq'=>'پرسش‌ها'];
    public const GROUPS=['design'=>'طراحی گرافیک','software'=>'توسعه نرم‌افزار','ai'=>'هوش مصنوعی'];
    public const PATHS=['service'=>'services','article'=>'articles','work'=>'portfolio','news'=>'news','page'=>'pages'];
    public const PAGES=['about','process','team','contact','privacy','terms','consultation'];
    protected $table='contents';
    protected $guarded=['id'];
    protected $casts=['published_at'=>'datetime','fixed'=>'boolean','concept'=>'boolean'];

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status','published')->where(fn($q)=>$q->whereNull('published_at')->orWhere('published_at','<=',now()));
    }
    public function media(){return $this->belongsTo(Media::class);}
    public function category(){return $this->belongsTo(self::class,'category_id');}
    public function path(): string
    {
        if($this->kind==='page' && in_array($this->slug,self::PAGES,true))return '/'.$this->slug;
        return '/'.self::PATHS[$this->kind].'/'.$this->slug;
    }
}
