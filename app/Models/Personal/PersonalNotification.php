<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalNotification extends Model
{
    use BelongsToCurrentUser;

    protected $table = 'personal_notifications';
    protected $fillable = [
        'user_id', 'title', 'message', 'category', 'priority',
        'related_type', 'related_id', 'remind_at', 'read_at',
        'dismissed_at', 'action_url',
    ];
    protected $casts = [
        'remind_at' => 'datetime',
        'read_at' => 'datetime',
        'dismissed_at' => 'datetime',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at')->whereNull('dismissed_at');
    }

    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }
}