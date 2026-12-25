<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Experience extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization','position','category','start_date','end_date','is_current',
        'description','responsibilities','skills','documentation_path','related_project_id',
        'status','is_featured','display_order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function relatedProject() { return $this->belongsTo(Project::class, 'related_project_id'); }
    public function albums() { return $this->hasMany(ExperienceAlbum::class)->orderBy('display_order'); }
}