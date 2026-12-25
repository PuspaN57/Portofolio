<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'profile_id',
        'platform',
        'label',
        'url',
        'icon',
        'display_order',
        'is_active',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}