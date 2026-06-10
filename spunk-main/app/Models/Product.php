<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'article_code',
        'description',
        'price',
        'compare_price',
        'image',
        'images',
        'colors',
        'sizes',
        'is_featured',
        'is_new',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'colors' => 'array',
            'sizes' => 'array',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
