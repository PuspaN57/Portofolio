<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalHabitLog extends Model
{
    protected $table = 'personal_habit_logs';

    protected $fillable = [
        'habit_id',
        'logged_date',
        'is_done',
        'note',
    ];

    protected $casts = [
        'logged_date' => 'date',
        'is_done' => 'boolean',
    ];

    public function habit(): BelongsTo
    {
        return $this->belongsTo(PersonalHabit::class, 'habit_id');
    }
}