<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalFreelanceProject extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_freelance_projects';
    protected $fillable = [
        'user_id', 'client_id', 'title', 'description', 'service_type',
        'total_price', 'paid_amount', 'start_date', 'deadline', 'completed_at',
        'status', 'progress_percent', 'notes',
    ];
    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'completed_at' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function client(): BelongsTo { return $this->belongsTo(PersonalClient::class, 'client_id'); }
    public function payments(): HasMany { return $this->hasMany(PersonalFreelancePayment::class, 'freelance_project_id'); }

    public function getRemainingAmountAttribute(): int
    {
        return max(0, $this->total_price - $this->paid_amount);
    }

    public function getPaymentProgressAttribute(): int
    {
        if ($this->total_price <= 0) return 0;
        return (int) min(100, round(($this->paid_amount / $this->total_price) * 100));
    }
}