<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalEvent extends Model
{
    use BelongsToCurrentUser;

    use HasFactory;

    protected $table = 'personal_events';
    protected $fillable = [
        'user_id', 'title', 'description', 'category', 'start_at', 'end_at',
        'all_day', 'location', 'color_hex', 'is_recurring', 'recurrence_rule', 'notes',
    ];
    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'all_day' => 'boolean',
        'is_recurring' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}