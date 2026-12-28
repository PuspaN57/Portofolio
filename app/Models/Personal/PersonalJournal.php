<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalJournal extends Model
{
    use BelongsToCurrentUser;

    use HasFactory;

    protected $table = 'personal_journals';
    protected $fillable = [
        'user_id', 'journal_date', 'title', 'mood', 'content',
        'gratitude', 'wins', 'challenges', 'tomorrow_plan', 'energy_level',
    ];
    protected $casts = ['journal_date' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}