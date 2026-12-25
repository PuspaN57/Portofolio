<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExperienceAlbum extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'experience_id','title','slug','category','event_date','location',
        'description','cover_photo_path','status','is_featured','display_order',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function experience() { return $this->belongsTo(Experience::class); }
    public function photos() { return $this->hasMany(ExperiencePhoto::class)->orderBy('display_order'); }
}