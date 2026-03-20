<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'target_amount',
        'starting_amount',
        'saved_amount',
        'category',
        'priority',
        'target_date',
        // NOTE: user_id, is_completed, completed_at are NOT here —
        // the controller sets these, not the user
    ];

    protected $casts = [
        // Decimal for exact precision — no rounding errors on financial data
        'target_amount'   => 'decimal:2',
        'starting_amount' => 'decimal:2',
        'saved_amount'    => 'decimal:2',

        // Carbon object — lets us call $goal->target_date->diffInDays(now())
        'target_date'     => 'date',

        // Stored as 0/1 in DB — cast to true/false in PHP
        'is_completed'    => 'boolean',

        // Carbon object — lets us call $goal->completed_at->format('M d, Y')
        'completed_at'    => 'datetime',
    ];

    // =============================================
    // ACCESSORS
    // =============================================

    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        $percentage = ($this->saved_amount / $this->target_amount) * 100;

        return min(round($percentage, 1), 100);
    }

    public function getRemainingAmountAttribute(): float
    {
        // max(..., 0) — never return negative even if overshot
        return max($this->target_amount - $this->saved_amount, 0);
    }

    public function getIsOnTrackAttribute(): bool
    {
        $totalDays   = $this->created_at->diffInDays($this->target_date);
        $elapsedDays = $this->created_at->diffInDays(now());

        if ($totalDays <= 0) {
            return false;
        }

        $expectedProgress = ($elapsedDays / $totalDays) * 100;

        return $this->progress_percentage >= $expectedProgress;
    }

    public function getFormattedSavedAmountAttribute(): string
    {
        return '₱' . number_format($this->saved_amount, 2, '.', ',');
    }

    public function getFormattedTargetAmountAttribute(): string
    {
        return '₱' . number_format($this->target_amount, 2, '.', ',');
    }

    public function getFormattedStartingAmountAttribute(): string
    {
        return '₱' . number_format($this->starting_amount, 2, '.', ',');
    }

    // =============================================
    // RELATIONSHIPS
    // =============================================

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        // This goal belongs to one specific user
        // Usage: $goal->user->full_name
        return $this->belongsTo(User::class, 'user_id');
    }

    public function savingsLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // This goal has many savings logs — latest first
        // Usage: $goal->savingsLogs
        //        $goal->savingsLogs()->sum('amount')
        return $this->hasMany(SavingsLog::class, 'goal_id')->latest();
    }
}