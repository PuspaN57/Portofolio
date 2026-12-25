<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAudit extends Model
{
    protected $table = 'login_audits';
    protected $fillable = ['user_id', 'event', 'ip_address', 'user_agent', 'message'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function record(string $event, ?int $userId = null, ?string $message = null): void
    {
        static::create([
            'user_id' => $userId ?? auth()->id(),
            'event' => $event,
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->userAgent() ?? '', 0, 500),
            'message' => $message,
        ]);
    }
}