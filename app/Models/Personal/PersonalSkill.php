<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalSkill extends Model
{
    use BelongsToCurrentUser;

    use HasFactory;

    protected $table = 'personal_skills';
    protected $fillable = ['user_id', 'name', 'category', 'target_level', 'current_level', 'color_hex', 'description', 'started_at'];
    protected $casts = ['started_at' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function logs(): HasMany { return $this->hasMany(PersonalSkillLog::class, 'skill_id'); }

    public function getTotalHoursAttribute(): float
    {
        return round($this->logs()->sum('duration_minutes') / 60, 1);
    }

    public function getHoursThisMonthAttribute(): float
    {
        $minutes = $this->logs()
            ->whereMonth('log_date', now()->month)
            ->whereYear('log_date', now()->year)
            ->sum('duration_minutes');
        return round($minutes / 60, 1);
    }
}