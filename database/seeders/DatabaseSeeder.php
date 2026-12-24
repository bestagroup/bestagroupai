<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Content,Media,Setting};

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function(){
            Setting::firstOrCreate(['id'=>1]);
            $categories=[];
            foreach(Content::GROUPS as $group=>$name){
                $categories[$group]=Content::firstOrCreate(['kind'=>'category','slug'=>$group],
                    ['title'=>$name,'status'=>'published','group'=>$group])->id;
            }
            $rows=json_decode(file_get_contents(__DIR__.'/content.json'),true,512,JSON_THROW_ON_ERROR);
            foreach($rows as $i=>$row){
                $key=['kind'=>$row['kind'],'slug'=>$row['slug']];
                $row+=['status'=>'published','position'=>10+$i,'published_at'=>now(),'fixed'=>$row['kind']==='page'];
                if(isset($row['group'])) $row['category_id']=$categories[$row['group']];
                if($row['kind']==='work'){
                    $row['media_id']=Media::firstOrCreate(['path'=>'assets/images/'.$row['slug'].'.webp'],
                        ['alt'=>'نمای مفهومی '.$row['title'],'managed'=>false])->id;
                }
                Content::firstOrCreate($key,$row);
            }
            foreach([
                'hero'=>['بستا، آژانسی هوشمند برای طراحی ایده‌های شما','از هویت بصری تا نرم‌افزارهای سازمانی، متخصصان بستا و عامل‌های هوش مصنوعی در کنار هم ایده‌تان را به محصول می‌رسانند.'],
                'work'=>['از مسئله تا طراحی','سه نمونهٔ مفهومی از شیوهٔ کار بستا'],
                'services'=>['تخصص‌های بستا','طراحی، مهندسی و هوش مصنوعی در یک تیم'],
                'journal'=>['مجله بستا','راهنمای تصمیم‌های طراحی و فناوری'],
                'invite'=>['از ایده‌تان بگویید','برای شروع، کافی است بگویید چه مسئله‌ای دارید.'],
            ] as $slug=>[$title,$summary]) Content::firstOrCreate(['kind'=>'section','slug'=>$slug],compact('title','summary')+['fixed'=>true,'status'=>'published']);
            foreach(['services'=>'خدمات','portfolio'=>'نمونه‌کارها','about'=>'درباره بستا','articles'=>'مجله','contact'=>'تماس با ما'] as $slug=>$title){
                Content::firstOrCreate(['kind'=>'menu','slug'=>$slug],compact('title')+['link'=>'/'.$slug,'status'=>'published','position'=>++$i]);
            }
        });
    }
}
