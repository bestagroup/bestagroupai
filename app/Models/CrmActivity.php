<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrmActivity extends Model
{
    public const TYPES = ['call'=>'تماس','meeting'=>'جلسه','note'=>'یادداشت','follow_up'=>'پیگیری'];
    protected $fillable = ['opportunity_id','actor_id','kind','description','follow_up_on'];
    protected $casts = ['follow_up_on'=>'date'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
