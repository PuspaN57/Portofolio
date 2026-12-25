<?php

namespace App\Models\Personal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalCompetitionDocument extends Model
{
    protected $table = 'personal_competition_documents';
    protected $fillable = ['competition_id', 'file_path', 'file_name', 'label'];

    public function competition(): BelongsTo { return $this->belongsTo(PersonalCompetition::class, 'competition_id'); }
}