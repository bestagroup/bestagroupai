<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Opportunity extends Model
{
    public const STAGES = [
        'new'=>'جدید', 'review'=>'بررسی', 'negotiation'=>'مذاکره',
        'proposal'=>'پیشنهاد', 'agreed'=>'توافق', 'converted'=>'تبدیل به پروژه', 'lost'=>'عدم موفقیت',
    ];

    protected $fillable = ['customer_id','brief_id','assignee_id','title','stage','follow_up_on','loss_reason'];
    protected $casts = ['follow_up_on'=>'date'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function brief(): BelongsTo
    {
        return $this->belongsTo(Brief::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(CrmActivity::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->seesSales()) {
            $query->whereRaw('1 = 0');
        } elseif (! $user->supervises()) {
            $query->where('assignee_id', $user->id);
        }
    }

    public function scopeDue(Builder $query): void
    {
        $query->whereNotIn('stage',['converted','lost'])->where('follow_up_on','<=',today()->toDateString());
    }
}
