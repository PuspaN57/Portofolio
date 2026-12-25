<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PersonalSavingsGoal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personal_savings_goals';

    protected $fillable = [
        'user_id', 'name', 'slug', 'category', 'target_amount', 'current_amount',
        'target_date', 'icon', 'color_hex', 'status', 'description',
    ];

    protected $casts = [
        'target_date' => 'date',
        'target_amount' => 'integer',
        'current_amount' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function ($goal) {
            if (empty($goal->user_id)) {
                $goal->user_id = auth()->id();
            }

            if (empty($goal->slug)) {
                $goal->slug = Str::slug($goal->name) . '-' . Str::random(4);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PersonalSavingsTransaction::class, 'savings_goal_id');
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->current_amount / $this->target_amount) * 100));
    }

    public function getRemainingAmountAttribute(): int
    {
        return (int) max(0, $this->target_amount - $this->current_amount);
    }

    public function getEstimatedMonthsRemainingAttribute(): ?int
    {
        if ($this->remaining_amount <= 0) {
            return null;
        }

        // Estimasi dari rata-rata setoran 3 bulan terakhir
        $totalLast3Months = (int) $this->transactions()
            ->where('type', 'deposit')
            ->where('transaction_date', '>=', now()->subMonths(3))
            ->sum('amount');

        if ($totalLast3Months <= 0) {
            return null;
        }

        $avgMonthly = $totalLast3Months / 3;

        return (int) ceil($this->remaining_amount / max(1, $avgMonthly));
    }
}