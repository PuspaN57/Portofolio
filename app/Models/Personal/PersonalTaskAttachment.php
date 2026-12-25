<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalTaskAttachment extends Model
{
    protected $table = 'personal_task_attachments';
    protected $fillable = ['task_id', 'file_path', 'file_name', 'mime_type', 'file_size'];

    public function task(): BelongsTo { return $this->belongsTo(PersonalTask::class, 'task_id'); }
}