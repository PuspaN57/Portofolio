<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id','title','slug','subtitle','short_description','description',
        'background','objective','creative_process','challenges','tools_technology',
        'final_result','role','client','project_date','cover_image','cover_alt',
        'status','is_featured','display_order','meta_title','meta_description',
        'video_url','demo_url','repo_url',
    ];

    protected $casts = [
        'project_date' => 'date',
        'is_featured'  => 'boolean',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProjectImage::class)->orderBy('display_order'); }
    public function skills() { return $this->belongsToMany(Skill::class, 'project_skills'); }
    public function models() { return $this->morphMany(ThreeDModel::class, 'modelable'); }

    public function getVideoEmbedUrlAttribute(): ?string
    {
        $url = (string) $this->video_url;

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/)|youtu\.be/)([\w-]{11})~', $url, $m)) {
            return "https://www.youtube-nocookie.com/embed/{$m[1]}";
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        return null;
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? Storage::url($this->cover_image) : null;
    }
}