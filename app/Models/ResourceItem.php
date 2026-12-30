<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceItem extends Model
{
    protected $table = 'resources';

    protected $fillable = [
        'title',
        'category',
        'description',
        'meta',
        'kind',
        'file_path',
        'external_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

