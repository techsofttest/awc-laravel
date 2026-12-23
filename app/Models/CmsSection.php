<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsSection extends Model
{
    protected $fillable = [
        'slug',
        'section_name',
        'label',
        'title',
        'subtitle',
        'description',
        'cta_text',
        'cta_link',
        'media_url',
        'poster_url',
        'media_type',
        'extra_data',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'extra_data' => 'array',
        'is_active' => 'boolean',
    ];
}

