<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PersonalGoal extends Model
{
    use BelongsToCurrentUser;

    protected $table = 'personal_goals';

    protected $fillable = [
        'user_id', 'title', 'slug', 'description', 'notes', 'category', 'start_date', 'end_date',
        'status', 'target_value', 'current_value', 'unit', 'priority', 'is_90_days_challenge',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_90_days_challenge' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($goal) {
            $goal->slug = $goal->slug ?: Str::slug($goal->title).'-'.Str::random(4);
        });
    }

    public function checklists(): HasMany
    {
        return $this->hasMany(PersonalGoalChecklist::class, 'goal_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(PersonalGoalEvaluation::class, 'goal_id');
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->status === 'achieved') {
            return 100;
        }

        if ((float) $this->target_value > 0) {
            return (int) min(100, round((float) $this->current_value / (float) $this->target_value * 100));
        }

        $total = $this->checklists->count();

        return $total ? (int) round($this->checklists->where('is_done', true)->count() / $total * 100) : 0;
    }

    public function getDaysRemainingAttribute(): int
    {
        return $this->end_date ? (int) max(0, now()->startOfDay()->diffInDays($this->end_date, false)) : 0;
    }
}
