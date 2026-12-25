<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name','category','icon','proficiency','description','is_featured','display_order'];
    protected $casts = ['is_featured' => 'boolean'];

    public function projects() { return $this->belongsToMany(Project::class, 'project_skills'); }
}