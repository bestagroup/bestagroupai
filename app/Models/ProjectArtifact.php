<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectArtifact extends Model
{
    public const TYPES = ['document'=>'مستند','delivery'=>'تحویل'];
    protected $fillable = ['project_id','actor_id','kind','title','notes','path','mime','bytes'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class,'actor_id');
    }
}
