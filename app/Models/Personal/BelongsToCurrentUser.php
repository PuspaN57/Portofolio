<?php

namespace App\Models\Personal;

trait BelongsToCurrentUser
{
    public static function bootBelongsToCurrentUser(): void
    {
        static::creating(function ($model) {
            $model->user_id = $model->user_id ?: auth()->id();
        });
    }
}
