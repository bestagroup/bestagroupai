<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class Brief extends Model
{
    protected $guarded=['id'];
    protected $hidden=['token','digest'];
    protected $casts=['answers'=>'array','consented_at'=>'datetime','budget'=>'string'];
    public function attachments(){ return $this->hasMany(Attachment::class); }
}
