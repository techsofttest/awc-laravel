<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'full_name',
        'slug',
        'code',
        'price',
        'image',
        'image_url',
        'description',
        'overview',
        'key_attributes',
        'attributes',
        'service_docs',
        'capacity',
        'lift',
        'application',
        'availability',
        'featured',
        'is_active',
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
        'featured' => 'boolean',
        'is_active' => 'boolean',
        'key_attributes' => 'array',
        'attributes' => 'array',
        'service_docs' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}

