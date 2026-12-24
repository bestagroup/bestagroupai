<?php
use App\Models\User;
use Illuminate\Support\Facades\{Artisan,Validator};
use Illuminate\Validation\Rules\Password;
Artisan::command('besta:owner {email} {--name=مدیر کل}',function(){
    $data=['name'=>$this->option('name'),'email'=>strtolower(trim($this->argument('email'))),
        'password'=>$this->secret('Password (minimum 12 characters)'),'password_confirmation'=>$this->secret('Confirm')];
    $v=Validator::make($data,['email'=>'required|email|max:190|unique:users','name'=>'required|string|max:120','password'=>['required','confirmed','max:72',Password::min(12)->letters()->numbers()]]);
    if(strlen($data['password']??'')>72){$this->error('Password must fit 72 bytes.');return 1;}
    if($v->fails()){$this->error($v->errors()->first());return 1;}
    $user=User::create($v->validated()+['role'=>'owner','active'=>true]);
    App\Services\Admin\Audit::record('ساخت مدیر کل از خط فرمان',$user);
    $this->info('مدیر کل ایجاد شد.');
})->purpose('Create a new owner with a hidden password prompt');
