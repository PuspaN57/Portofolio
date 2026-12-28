<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;

class PersonalGoalChecklist extends Model
{
    protected $table = 'personal_goal_checklists';

    protected $fillable = ['goal_id', 'title', 'description', 'is_done', 'done_at', 'due_date', 'display_order'];

    protected $casts = ['is_done' => 'boolean', 'done_at' => 'datetime', 'due_date' => 'date'];
}
