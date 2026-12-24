<?php
namespace App\Http\Controllers;

use App\Models\{Attachment,Brief,Content};
use App\Services\CaptureBrief;
use App\Services\Admin\Audit;
use App\Http\Requests\BriefRequest;
use Illuminate\Support\Facades\{Gate,Storage};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class BriefController
{
    public function form(Request $request)
    {
        $kind=match ($request->path()){'consultation'=>'consultation','contact'=>'contact',default=>'project'};
        $entry=$kind==='project'?null:Content::live()->where('kind','page')->where('slug',$kind)->firstOrFail();
        $services=Content::live()->where('kind','service')->orderBy('position')->get();
        $selected=$request->query('service');
        if(!is_string($selected) || !$services->containsStrict('slug',$selected)) $selected='';
        $token=(string)Str::uuid();
        return view('web.brief',compact('kind','token','entry','services','selected'));
    }
    public function store(BriefRequest $request,CaptureBrief $capture)
    {
        try {
            $brief=$capture->store($request->validated());
        }catch(HttpExceptionInterface $e){ throw $e; }
        catch(\Throwable $e){
            logger()->error('Intake unavailable',['exception'=>$e::class]);
            abort(503);
        }
        return redirect('/receipt',303)->with('receipt',$brief->code);
    }
    public function receipt(Request $request)
    {
        abort_unless($code=$request->session()->get('receipt'),404);
        $request->session()->keep('receipt');
        return view('web.receipt',compact('code'));
    }
    public function show(Brief $brief)
    {
        Gate::authorize('read-brief',$brief);
        Audit::record('مشاهده بریف',$brief);
        return view('cms.brief',['brief'=>$brief->load('attachments')]);
    }
    public function download(Attachment $attachment)
    {
        Gate::authorize('read-brief',$attachment->brief);
        $disk=Storage::disk('local');
        abort_unless($disk->exists($attachment->path),404);
        Audit::record('دریافت پیوست درخواست',$attachment);
        $extension=match($attachment->mime){'application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png',default=>'bin'};
        return $disk->download($attachment->path,"brief-{$attachment->id}.{$extension}",['Content-Type'=>'application/octet-stream']);
    }
}
