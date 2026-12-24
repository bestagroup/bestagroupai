<?php
namespace App\Http\Controllers;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

final class StudioController
{
    private const HEADINGS=[
        'services'=>['خدمات بستا','از طراحی هویت بصری تا ساخت نرم‌افزار و اتوماسیون هوشمند، خروجی هر خدمت را بررسی کنید.'],
        'portfolio'=>['نمونه‌کارها','از شناخت مسئله تا انتخاب راه‌حل، مسیر طراحی هر نمونه را دنبال کنید.'],
        'articles'=>['مجله بستا','راهنمای تصمیم‌گیری برای طراحی، توسعه نرم‌افزار و استفاده از هوش مصنوعی.'],
        'news'=>['اخبار و اطلاعیه‌ها','رویدادها و اطلاعیه‌های تأییدشده بستا را همراه با منبع بخوانید.'],
        'faq'=>['پرسش‌های متداول','پاسخ پرسش‌های پیش از شروع همکاری، از تعیین نیاز تا تحویل پروژه.'],
    ];

    public function home()
    {
        $items=Content::live()->whereIn('kind',['section','service'])->with('media')->orderBy('position')->orderBy('id')->get();
        $sections=$items->where('kind','section')->keyBy('slug');
        return view('web.home',[
            'sections'=>$sections,'services'=>$items->where('kind','service')->groupBy('group'),
            'works'=>Content::live()->with('media')->where('kind','work')->orderBy('position')->limit(3)->get(),
            'articles'=>Content::live()->where('kind','article')->orderByDesc('id')->limit(3)->get(),
            'news'=>Content::live()->where('kind','news')->orderByDesc('id')->first(),
            'title'=>$sections->get('hero')?->meta_title??'بستا گروپ | طراحی گرافیک، نرم‌افزار و هوش مصنوعی',
            'description'=>$sections->get('hero')?->meta_description??$sections->get('hero')?->summary,
            'image'=>$sections->get('hero')?->media?->path,
        ]);
    }

    public function catalog(Request $request,string $path)
    {
        [$title,$description]=self::HEADINGS[$path];
        $kind=$path==='faq'?'faq':array_search($path,Content::PATHS,true);
        $category=$request->query('category');
        $categories=Content::live()->where('kind','category')
            ->whereIn('id',Content::live()->where('kind',$kind)->select('category_id'))->get();
        $rows=Content::live()->where('kind',$kind)->with(['media','category'=>fn($q)=>$q->live()]);
        if($category!==null){
            abort_unless(is_string($category) && ($filter=$categories->firstWhere('slug',$category)),404);
            $rows->where('category_id',$filter->id);
            $title.=' | '.$filter->title;
        }
        if(in_array($kind,['news','article']))$rows->orderByDesc('published_at')->orderByDesc('id');
        $items=$rows->orderBy('position')->orderBy('id')->paginate(15)->withQueryString();
        return view('web.list',compact('title','description','items','categories','kind','path','category'));
    }

    public function page(Request $request,string $pageName)
    {
        return $this->detail($request,'pages',$pageName);
    }
    public function detail(Request $request,string $path,string $slug)
    {
        $kind=array_search($path,Content::PATHS,true);
        $entry=Content::live()->where(compact('kind','slug'))->with('media')->firstOrFail();
        abort_unless($entry->path()==='/'.$request->path(),404);
        $origin=$request->query('service');
        $related=collect();
        $service=null;
        if($kind==='service'){
            $service=$entry;
            $related=Content::live()->where('kind','work')->where('group',$entry->group)->with('media')->limit(3)->get();
        }elseif($kind==='work'){
            $related=Content::live()->where('kind','service')->where('group',$entry->group)->orderBy('position')->get();
            if(is_string($origin))$service=$related->firstWhere('slug',$origin);
        }elseif(in_array($kind,['article','news'])){
            $related=Content::live()->where('kind',$kind)->whereKeyNot($entry->id)->orderByDesc('id')->limit(3)->get();
        }
        return view('web.detail',compact('entry','kind','related','service'));
    }
    public function sitemap()
    {
        $paths=['/','/services','/portfolio','/articles','/news','/faq','/start-a-project'];
        $xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $rows=Content::live()->whereIn('kind',array_keys(Content::PATHS))->get(['kind','slug']);
        foreach(array_merge($paths,$rows->map->path()->all()) as $path)
            $xml.='<url><loc>'.htmlspecialchars(url($path),ENT_QUOTES|ENT_XML1,'UTF-8').'</loc></url>';
        return response($xml.'</urlset>',200,['Content-Type'=>'application/xml; charset=utf-8']);
    }
    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /receipt\nSitemap: ".url('/sitemap.xml')."\n",200,['Content-Type'=>'text/plain']);
    }
}
