<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalJobApplication extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_job_applications';
    protected $fillable = [
        'user_id', 'company', 'position', 'location', 'job_type', 'source',
        'application_url', 'applied_at', 'deadline', 'status', 'salary_range', 'notes',
    ];
    protected $casts = [
        'applied_at' => 'date',
        'deadline' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}