<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;

class PersonalGoalEvaluation extends Model
{
    protected $table = 'personal_goal_evaluations';

    protected $fillable = ['goal_id', 'week_start', 'progress_percent', 'notes', 'wins', 'challenges', 'next_week_plan'];

    protected $casts = ['week_start' => 'date'];
}
