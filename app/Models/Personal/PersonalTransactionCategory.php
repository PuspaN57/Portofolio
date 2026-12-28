<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalTransactionCategory extends Model
{
    use BelongsToCurrentUser;

    protected $table = 'personal_transaction_categories';
    protected $fillable = ['user_id', 'name', 'type', 'color_hex', 'icon', 'is_default'];
    protected $casts = ['is_default' => 'boolean'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function transactions(): HasMany { return $this->hasMany(PersonalTransaction::class, 'category_id'); }
}