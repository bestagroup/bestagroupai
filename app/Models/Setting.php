<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class Setting extends Model
{
    protected $fillable=['phone','email','address'];
}
