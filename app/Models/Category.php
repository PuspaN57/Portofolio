<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name','slug','type','description','color_hex','display_order','is_active'];

    public function projects(): HasMany { return $this->hasMany(Project::class); }
    public function threeDModels(): HasMany { return $this->hasMany(ThreeDModel::class); }
}