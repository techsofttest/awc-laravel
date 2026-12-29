<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'number',
        'title',
        'slug',
        'description',
        'overview_details',
        'whats_included',
        'icon',
        'image',
        'image_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'whats_included' => 'array',
    ];
}

