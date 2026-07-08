<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\morphToMany;

class Page extends Model
{
    use HasFactory;

    public function tags(): morphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
