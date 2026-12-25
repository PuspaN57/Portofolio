<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ExperiencePhoto extends Model
{
    protected $fillable = ['experience_album_id','photo_path','caption','alt_text','taken_at','display_order'];
    protected $casts = ['taken_at' => 'date'];

    public function album() { return $this->belongsTo(ExperienceAlbum::class, 'experience_album_id'); }
    public function getUrlAttribute(): string { return Storage::url($this->photo_path); }
}