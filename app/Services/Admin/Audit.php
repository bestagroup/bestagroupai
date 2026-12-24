<?php

namespace App\Services\Admin;

use App\Models\AuditEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class Audit
{
    public static function record(string $action, ?Model $subject = null, ?string $detail = null): void
    {
        AuditEntry::create([
            'actor_id' => Auth::id(),
            'action' => mb_substr($action, 0, 120),
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'detail' => $detail !== null ? mb_substr($detail, 0, 400) : null,
        ]);
    }
}
