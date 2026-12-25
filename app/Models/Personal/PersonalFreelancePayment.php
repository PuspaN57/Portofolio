<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalFreelancePayment extends Model
{
    protected $table = 'personal_freelance_payments';
    protected $fillable = ['freelance_project_id', 'amount', 'paid_at', 'method', 'reference', 'notes'];
    protected $casts = ['paid_at' => 'date'];

    public function project(): BelongsTo { return $this->belongsTo(PersonalFreelanceProject::class, 'freelance_project_id'); }
}