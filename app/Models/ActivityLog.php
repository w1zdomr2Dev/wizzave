<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        // NOTE: user_id is NOT here —
        // the controller sets this, not the user
    ];

    // No $casts needed — action is just a plain string

    // =============================================
    // RELATIONSHIPS
    // =============================================

    public function user(): BelongsTo
    {
        // This log belongs to one specific user
        // Usage: $log->user->full_name
        return $this->belongsTo(User::class, 'user_id');
    }
}
