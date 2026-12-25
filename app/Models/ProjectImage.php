<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProjectImage extends Model
{
    protected $fillable = ['project_id','image_path','alt_text','caption','display_order'];

    public function project() { return $this->belongsTo(Project::class); }
    public function getUrlAttribute(): string { return Storage::url($this->image_path); }
}