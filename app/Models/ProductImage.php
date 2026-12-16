<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageUrlAttribute(): string
    {
        $rawImg = ltrim((string) $this->image, '/');

        if (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
            return $rawImg;
        }

        if (file_exists(public_path('image/' . $rawImg))) {
            return asset('image/' . $rawImg);
        }

        return asset('images/pizza-banner.jpg');
    }
}