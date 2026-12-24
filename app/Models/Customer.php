<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['organization_id', 'name', 'phone', 'email'];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->supervises()) {
            $query->where(function (Builder $q) use ($user) {
                $q->whereHas('opportunities', fn (Builder $op) => $op->visibleTo($user))
                  ->orWhereHas('projects', fn (Builder $pr) => $pr->visibleTo($user));
            });
        }
    }
}
