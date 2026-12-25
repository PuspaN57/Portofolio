<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    protected $table = 'timeline';
    protected $fillable = [
        'title','subtitle','description','event_date','year_label',
        'category','icon','image_path','status','display_order',
    ];
    protected $casts = ['event_date' => 'date'];
}