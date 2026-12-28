<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalClient extends Model
{
    use BelongsToCurrentUser;

    use HasFactory, SoftDeletes;

    protected $table = 'personal_clients';
    protected $fillable = ['user_id', 'name', 'company', 'email', 'phone', 'instagram', 'website', 'address', 'notes', 'status'];

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function projects(): HasMany { return $this->hasMany(PersonalFreelanceProject::class, 'client_id'); }
}