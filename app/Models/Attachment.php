<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class Attachment extends Model
{
    protected $fillable=['mime','path','bytes'];
    public function brief(){return $this->belongsTo(Brief::class);}
}
