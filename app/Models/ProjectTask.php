<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectTask extends Model
{
    public const STATUSES = ['todo'=>'انجام نشده','doing'=>'در حال انجام','done'=>'انجام شده'];
    protected $fillable = ['project_id','assignee_id','title','description','due_on','status','completed_at'];
    protected $casts = ['due_on'=>'date','completed_at'=>'datetime'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class,'assignee_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->seesProjects()) {
            $query->whereRaw('1 = 0');
        } elseif (! $user->supervises()) {
            $query->where(fn (Builder $q) => $q->where('assignee_id',$user->id)
                ->orWhereHas('project', fn (Builder $p) => $p->visibleTo($user)));
        }
    }
}
