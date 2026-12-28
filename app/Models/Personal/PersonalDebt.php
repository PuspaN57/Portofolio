<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalDebt extends Model
{
    use BelongsToCurrentUser;

    use SoftDeletes;

    protected $table = 'personal_debts';
    protected $fillable = [
        'user_id', 'name', 'creditor', 'total_amount', 'paid_amount',
        'due_date', 'installment_count', 'installment_amount', 'status', 'notes',
    ];
    protected $casts = ['due_date' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function payments(): HasMany { return $this->hasMany(PersonalDebtPayment::class, 'debt_id'); }

    public function getRemainingAmountAttribute(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total_amount <= 0) return 0;
        return (int) min(100, round(($this->paid_amount / $this->total_amount) * 100));
    }
}