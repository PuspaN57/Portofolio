<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','full_name','display_name','tagline','alternative_tagline',
        'bio','philosophy','vision','goals','avatar_path','cover_path',
        'location','email_public','phone_public','professional_identities','status',
    ];

    protected $casts = [
        'professional_identities' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function socialLinks() { return $this->hasMany(SocialLink::class)->orderBy('display_order'); }
}