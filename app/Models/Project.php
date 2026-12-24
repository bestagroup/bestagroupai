<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    public const PHASES = ['planning'=>'برنامه‌ریزی','design'=>'طراحی','execution'=>'اجرا','review'=>'بازبینی','delivery'=>'تحویل'];
    public const STATUSES = ['active'=>'در حال اجرا','paused'=>'متوقف','completed'=>'تکمیل‌شده','cancelled'=>'لغو شده'];

    protected $fillable = ['customer_id','opportunity_id','assignee_id','title','scope','starts_on','ends_on','phase','status'];
    protected $casts = ['starts_on'=>'date','ends_on'=>'date'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(ProjectArtifact::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->seesProjects()) {
            $query->whereRaw('1 = 0');
        } elseif (! $user->supervises()) {
            $query->where('assignee_id', $user->id);
        }
    }

    public function scopeWithProgress(Builder $query): void
    {
        $query->withCount(['tasks','tasks as done_count' => fn (Builder $t) => $t->where('status','done')]);
    }

    public function progress(): ?int
    {
        return $this->tasks_count ? (int) round($this->done_count * 100 / $this->tasks_count) : null;
    }
}
