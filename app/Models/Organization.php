<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = ['name','industry','phone','address'];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->supervises()) {
            $query->whereHas('customers', fn (Builder $q) => $q->visibleTo($user));
        }
    }
}
