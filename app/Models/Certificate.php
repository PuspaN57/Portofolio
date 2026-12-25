<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'achievement_id','title','issuer','credential_id','issued_at','expires_at',
        'file_path','image_path','is_active','display_order',
    ];
    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function achievement() { return $this->belongsTo(Achievement::class); }
}