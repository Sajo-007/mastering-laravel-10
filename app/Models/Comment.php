<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\morphToMany;

class Comment extends Model
{
    use HasFactory;

    /**
     * Get the parent commentable model (post or video).
     */
    public function commentable(): MorphTo
    {
        return $this->MorphtTo();
    }

    public function tags(): morphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
