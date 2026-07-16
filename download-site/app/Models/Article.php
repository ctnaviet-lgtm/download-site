<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'thumbnail', 'author', 'is_published', 'views_count'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
