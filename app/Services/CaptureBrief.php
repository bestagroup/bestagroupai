<?php
namespace App\Services;

use App\Models\Brief;
use App\Services\Admin\Intake;
use App\Http\Requests\BriefRequest;
use Illuminate\Support\{Arr,Str};
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Database\UniqueConstraintViolationException;
use Throwable;

final class CaptureBrief
{
    public function __construct(private readonly Intake $intake){}

    public function store(array $data): Brief
    {
        $files=Arr::pull($data,'files')??[];
        $data['fingerprints']=array_map(fn($f)=>hash_file('sha256',$f->getRealPath()),$files);
        ksort($data);
        $digest=hash('sha256',json_encode($data,JSON_THROW_ON_ERROR));
        $existing=Brief::where('token',$data['token'])->first();
        if($existing) return $this->replay($existing,$digest);
        $answers=[];
        foreach(BriefRequest::QUESTIONS as $key=>$label){
            if(isset($data[$key])) $answers[$label]=$data[$key];
        }
        $stored=[];
        try {
            foreach($files as $file){
                $path=$file->store('briefs/'.now()->format('Y/m'),'local');
                if(!$path)throw new \RuntimeException('Private write failed');
                $stored[]=['path'=>$path,'mime'=>$file->getMimeType(),'bytes'=>$file->getSize()];
            }
            return DB::transaction(function()use($data,$stored,$answers,$digest){
                $brief=Brief::create(Arr::only($data,['token','kind','service','name','company','phone','email','budget','timeline','details'])+[
                    'code'=>'BG-'.strtoupper(bin2hex(random_bytes(7))),'digest'=>$digest,
                    'consented_at'=>now(),'answers'=>$answers,
                ]);
                $brief->attachments()->createMany($stored);
                $this->intake->create($brief);
                return $brief;
            },3);
        }catch(Throwable $e){
            foreach($stored as $file) Storage::disk('local')->delete($file['path']);
            if($e instanceof UniqueConstraintViolationException && ($prior=Brief::where('token',$data['token'])->first())){
                return $this->replay($prior,$digest);
            }
            throw $e;
        }
    }
    private function replay(Brief $brief,string $digest):Brief
    {
        abort_unless(hash_equals($brief->digest,$digest),409);
        return $brief;
    }
}
