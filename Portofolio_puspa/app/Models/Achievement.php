<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title','slug','category','issuer','achieved_at','description',
        'image_path','credential_url','status','is_featured','display_order',
    ];
    protected $casts = ['achieved_at' => 'date', 'is_featured' => 'boolean'];

    public function certificates() { return $this->hasMany(Certificate::class); }
}