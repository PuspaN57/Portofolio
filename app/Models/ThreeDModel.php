<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThreeDModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'three_d_models';

    protected $fillable = [
        'category_id','modelable_type','modelable_id','title','slug','description',
        'file_path','thumbnail_path','environment_settings','file_size',
        'polygon_count','tags','status','is_featured','display_order',
    ];

    protected $casts = [
        'environment_settings' => 'array',
        'tags' => 'array',
        'is_featured' => 'boolean',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function modelable() { return $this->morphTo(); }
    public function annotations() { return $this->hasMany(ModelAnnotation::class); }
}

