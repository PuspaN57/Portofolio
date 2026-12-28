<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalCompetition extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_competitions';
    protected $fillable = [
        'user_id', 'name', 'organizer', 'category', 'registration_url', 'registration_fee',
        'registration_open', 'registration_deadline', 'submission_deadline',
        'event_start', 'event_end', 'requirements', 'prize', 'status',
        'prep_progress', 'notes', 'result_notes',
    ];
    protected $casts = [
        'registration_open' => 'date',
        'registration_deadline' => 'date',
        'submission_deadline' => 'date',
        'event_start' => 'date',
        'event_end' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function documents(): HasMany { return $this->hasMany(PersonalCompetitionDocument::class, 'competition_id'); }

    public function getDaysToSubmissionAttribute(): ?int
    {
        if (!$this->submission_deadline) return null;
        return max(0, now()->diffInDays($this->submission_deadline, false));
    }
}