<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalGoal extends Model
{
    protected $table = 'personal_goals';

    protected $fillable = [
        'user_id', 'title', 'description', 'category',
        'start_date', 'target_date', 'status', 'progress',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_date' => 'date',
    ];

    public function checklists(): HasMany
    {
        return $this->hasMany(PersonalGoalChecklist::class, 'goal_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(PersonalGoalEvaluation::class, 'personal_goal_id');
    }
}