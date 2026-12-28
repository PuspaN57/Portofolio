<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelAnnotation extends Model
{
    protected $fillable = ['three_d_model_id','label','description','position'];
    protected $casts = ['position' => 'array'];

    public function threeDModel() { return $this->belongsTo(ThreeDModel::class); }
}