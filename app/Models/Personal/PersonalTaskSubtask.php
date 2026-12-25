<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalTaskSubtask extends Model
{
    protected $table = 'personal_task_subtasks';
    protected $fillable = ['task_id', 'title', 'is_done', 'done_at', 'display_order'];
    protected $casts = ['is_done' => 'boolean', 'done_at' => 'datetime'];

    public function task(): BelongsTo { return $this->belongsTo(PersonalTask::class, 'task_id'); }
}