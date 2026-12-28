<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalBudget extends Model
{
    use BelongsToCurrentUser;

    protected $table = 'personal_budgets';
    protected $fillable = ['user_id', 'category_id', 'month', 'budget_amount', 'spent_amount', 'notes'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function category(): BelongsTo { return $this->belongsTo(PersonalTransactionCategory::class, 'category_id'); }

    public function getProgressPercentAttribute(): int
    {
        if ($this->budget_amount <= 0) return 0;
        return (int) min(100, round(($this->spent_amount / $this->budget_amount) * 100));
    }
}