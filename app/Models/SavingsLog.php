<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id',  
        'user_id',   
        'amount',
        'date',
        'notes',
        // NOTE: goal_id and user_id are NOT here —
        // the controller sets these, not the user
    ];

    protected $casts = [
        // Decimal for exact precision — no rounding errors on financial data
        'amount' => 'decimal:2',

        // Carbon object — lets us call $log->date->format('M d, Y')
        'date'   => 'date',
    ];

    // =============================================
    // RELATIONSHIPS
    // =============================================

    public function goal(): BelongsTo
    {
        // This log belongs to one specific goal
        // Usage: $log->goal->title
        return $this->belongsTo(Goal::class, 'goal_id');
    }

    public function user(): BelongsTo
    {
        // This log belongs to one specific user
        // Usage: $log->user->full_name
        return $this->belongsTo(User::class, 'user_id');
    }
}