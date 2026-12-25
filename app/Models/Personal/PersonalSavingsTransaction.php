<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalSavingsTransaction extends Model
{
    protected $table = 'personal_savings_transactions';
    protected $fillable = ['savings_goal_id', 'amount', 'type', 'transaction_date', 'notes'];
    protected $casts = ['transaction_date' => 'date'];

    public function goal(): BelongsTo { return $this->belongsTo(PersonalSavingsGoal::class, 'savings_goal_id'); }
}