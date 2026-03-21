<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',      
        'target_amount',
        'starting_amount',
        'saved_amount',
        'category',
        'priority',
        'target_date',
        'user_id',
    ];

    protected $casts = [
        'target_amount'   => 'decimal:2',
        'starting_amount' => 'decimal:2',
        'saved_amount'    => 'decimal:2',
        'target_date'     => 'date',
        'is_completed'    => 'boolean',
        'completed_at'    => 'datetime',
    ];

    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_amount <= 0) return 0;
        return min(round(($this->saved_amount / $this->target_amount) * 100, 1), 100);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max($this->target_amount - $this->saved_amount, 0);
    }

    public function getIsOnTrackAttribute(): bool
    {
        $totalDays   = $this->created_at->diffInDays($this->target_date);
        $elapsedDays = $this->created_at->diffInDays(now());
        if ($totalDays <= 0) return false;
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function savingsLogs(): HasMany
    {
        return $this->hasMany(SavingsLog::class, 'goal_id')->latest();
    }
}