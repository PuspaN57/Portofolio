<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalSkillLog extends Model
{
    protected $table = 'personal_skill_logs';
    protected $fillable = ['skill_id', 'log_date', 'duration_minutes', 'notes', 'resource_url'];
    protected $casts = ['log_date' => 'date'];

    public function skill(): BelongsTo { return $this->belongsTo(PersonalSkill::class, 'skill_id'); }
}