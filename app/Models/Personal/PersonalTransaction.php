<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalTransaction extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_transactions';
    protected $fillable = [
        'user_id', 'category_id', 'type', 'title', 'description', 'amount',
        'transaction_date', 'payment_method', 'reference', 'is_recurring', 'recurrence_rule',
    ];
    protected $casts = [
        'transaction_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function category(): BelongsTo { return $this->belongsTo(PersonalTransactionCategory::class, 'category_id'); }
}