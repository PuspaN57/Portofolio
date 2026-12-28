<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalTask extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_tasks';

    protected $fillable = [
        'user_id', 'title', 'description', 'category', 'start_date', 'deadline',
        'priority', 'status', 'progress_percent', 'is_recurring', 'recurrence_rule',
        'recurrence_end', 'parent_task_id', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'is_recurring' => 'boolean',
        'recurrence_end' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function subtasks(): HasMany { return $this->hasMany(PersonalTaskSubtask::class, 'task_id')->orderBy('display_order'); }
    public function attachments(): HasMany { return $this->hasMany(PersonalTaskAttachment::class, 'task_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(PersonalTask::class, 'parent_task_id'); }
    public function children(): HasMany { return $this->hasMany(PersonalTask::class, 'parent_task_id'); }

    public function getSubtasksProgressAttribute(): int
    {
        $total = $this->subtasks->count();
        if ($total === 0) return $this->progress_percent;
        $done = $this->subtasks->where('is_done', true)->count();
        return (int) round(($done / $total) * 100);
    }
}