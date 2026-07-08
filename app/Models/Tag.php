<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\morphToMany;

class Tag extends Model
{
    use HasFactory;

    /**
     * Get all of the posts that are assigned this tag.
     */
    public function posts(): morphToMany
    {
        return $this->morphedByMany(Post::class, 'taggable');
    }

    /**
     * Get all of the videos that are assigned this tag.
     */
    public function videos(): morphToMany
    {
        return $this->morphedByMany(Video::class, 'taggable');
    }

    /**
     * Get all of the pages that are assigned this tag.
     */
    public function pages(): morphToMany
    {
        return $this->morphedByMany(Page::class, 'taggable');
    }

    /**
     * Get all of the comments that are assigned this tag.
     */
    public function comments(): morphToMany
    {
        return $this->morphedByMany(Comment::class, 'taggable');
    }
}
