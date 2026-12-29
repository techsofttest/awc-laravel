<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'published_date',
        'read_time',
        'image',
        'summary',
        'content',
        'link',
        'is_published',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'robots',
        'og_title',
        'og_description',
        'og_image',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}

