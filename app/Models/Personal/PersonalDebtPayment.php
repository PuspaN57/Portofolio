<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalDebtPayment extends Model
{
    protected $table = 'personal_debt_payments';
    protected $fillable = ['debt_id', 'amount', 'paid_at', 'method', 'notes'];
    protected $casts = ['paid_at' => 'date'];

    public function debt(): BelongsTo { return $this->belongsTo(PersonalDebt::class, 'debt_id'); }
}