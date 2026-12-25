<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalHabit extends Model
{
    protected $table = 'personal_habits';

    protected $fillable = [
        'user_id', 'name', 'description', 'category', 'frequency',
        'target_per_week', 'color_hex', 'icon', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    // Isi user_id otomatis dengan akun yang sedang login saat habit dibuat.
    protected static function booted(): void
    {
        static::creating(function (self $habit) {
            if (empty($habit->user_id)) {
                $habit->user_id = auth()->id();
            }
        });
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PersonalHabitLog::class, 'habit_id');
    }

    // Jumlah hari berturut-turut yang selesai sampai hari ini.
    public function getCurrentStreakAttribute(): int
    {
        $streak = 0;
        $day = today();

        while ($this->logs()->whereDate('logged_date', $day)->where('is_done', true)->exists()) {
            $streak++;
            $day = $day->copy()->subDay();
        }

        return $streak;
    }
}