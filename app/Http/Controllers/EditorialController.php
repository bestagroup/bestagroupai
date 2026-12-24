<?php
namespace App\Http\Controllers;
use App\Http\Requests\ContentRequest;
use App\Models\{Content,Media,Setting};
use App\Services\Admin\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class EditorialController
{
    public function index(Request $request)
    {
        $kind=$request->query('kind','page');
        abort_unless(is_string($kind) && isset(Content::KINDS[$kind]),404);
        $q=mb_substr((string)$request->string('q')->trim(),0,80);
        $rows=Content::where('kind',$kind)->when($q!=='',fn($s)=>$s->where('title','like',"%$q%"))
            ->orderBy('position')->orderByDesc('id')->paginate(25)->withQueryString();
        return view('cms.index',compact('rows','kind','q'));
    }
    public function form(Request $request,?Content $entry=null)
    {
        $kind=$entry?->kind??$request->query('kind','page');
        abort_unless(is_string($kind) && isset(Content::KINDS[$kind]) && ($entry || $kind!=='section'),404);
        $entry??=new Content(['kind'=>$kind,'position'=>100,'concept'=>true,'status'=>'draft']);
        return view('cms.form',compact('entry','kind')+[
            'categories'=>Content::where('kind','category')->get(['id','title']),
            'images'=>Media::latest('id')->get(['id','alt']),
        ]);
    }

    public function save(ContentRequest $request,?Content $entry=null)
    {
        $data=$request->fields();
        DB::transaction(function() use ($entry,$data) {
            $row=$entry ? Content::lockForUpdate()->findOrFail($entry->id) : new Content;
            $row->fill($data);
            $attributes = [
                'kind'=>'نوع', 'slug'=>'نامک', 'title'=>'عنوان', 'summary'=>'خلاصه', 'body'=>'متن',
                'meta_title'=>'عنوان سئو', 'meta_description'=>'توضیح سئو', 'position'=>'ترتیب',
                'status'=>'وضعیت', 'group'=>'حوزه', 'link'=>'پیوند', 'media_id'=>'تصویر',
                'category_id'=>'دسته', 'published_at'=>'زمان انتشار', 'concept'=>'نوع نمونه',
            ];
            $changes = array_intersect_key($attributes, $row->getDirty());
            $detail = $row->status === 'draft' ? 'پیش‌نویس' :
                ($row->published_at?->isFuture() ? 'زمان‌بندی‌شده' : 'انتشار');
            if ($entry && $changes) $detail .= ' · '.implode('، ', $changes);
            $row->saveOrFail();
            Audit::record($entry?'ویرایش محتوا':'ساخت محتوا',$row,$detail);
        });
        cache()->forget('studio.contact');
        return redirect('/admin/content?kind='.$data['kind'])->with('status','محتوا ذخیره شد.');
    }

    public function remove(Content $entry)
    {
        if($entry->fixed || Content::where('category_id',$entry->id)->exists())
            return back()->withErrors(['delete'=>'این ردیف ثابت یا در حال استفاده است.']);
        DB::transaction(function() use($entry){
            Audit::record('حذف محتوا',$entry,$entry->slug);
            $entry->delete();
        });
        return back()->with('status','حذف شد.');
    }

    public function library()
    {
        return view('cms.library',['images'=>Media::latest('id')->paginate(18),'info'=>Setting::firstOrNew(['id'=>1])]);
    }
    public function upload(Request $request)
    {
        $data=$request->validate(['image'=>'required|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=4096,max_height=4096','alt'=>'required|string|max:190']);
        $img=@imagecreatefromstring($data['image']->get());
        if(!$img)throw ValidationException::withMessages(['image'=>'خواندن تصویر ممکن نیست.']);
        if(imagesx($img)>1800)$img=imagescale($img,1800);
        ob_start(); $ok=imagewebp($img,null,84); $bytes=ob_get_clean();
        if(!$ok || !$bytes)throw ValidationException::withMessages(['image'=>'پردازش تصویر ممکن نیست.']);
        $file=Str::uuid().'.webp';
        Storage::disk('media')->put($file,$bytes);
        try{
            DB::transaction(function() use ($data,$file){
                $image=Media::create(['path'=>'media/'.$file,'alt'=>$data['alt']]);
                Audit::record('افزودن تصویر عمومی',$image);
            });
        }catch(\Throwable $error){Storage::disk('media')->delete($file);throw $error;}
        return back()->with('status','تصویر به کتابخانه اضافه شد.');
    }
    public function deleteMedia(Media $media)
    {
        if(!$media->managed || Content::where('media_id',$media->id)->exists())
            return back()->withErrors(['image'=>'تصویر پیش‌فرض یا در حال استفاده است.']);
        DB::transaction(function()use($media){
            Audit::record('حذف تصویر',$media);
            $media->delete();
        });
        Storage::disk('media')->delete(basename($media->path));
        return back()->with('status','تصویر حذف شد.');
    }
    public function settings(Request $request)
    {
        $data=$request->validate(['phone'=>['nullable','string','regex:/^\+?[0-9]{8,15}$/D'],'email'=>'nullable|email:rfc|max:190','address'=>'nullable|string|max:240']);
        DB::transaction(function()use($data){
            $info=Setting::firstOrNew(['id'=>1]);
            $info->fill($data)->save();
            Audit::record('تغییر اطلاعات تماس عمومی',$info);
        });
        cache()->forget('studio.contact');
        return back()->with('status','اطلاعات تماس ذخیره شد.');
    }
}
