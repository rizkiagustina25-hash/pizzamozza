<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'image',
        'stock',
        'saw_score',
        'is_best_seller',
    ];

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function toppings(): HasMany
    {
        return $this->hasMany(ProductTopping::class)->orderBy('sort_order');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function sawEvaluations(): HasMany
    {
        return $this->hasMany(SawEvaluation::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) ($this->ratings()->avg('rating') ?? 0), 1);
    }

    public function getImageUrlAttribute(): string
    {
        $rawImg = $this->image ? ltrim($this->image, '/') : null;

        if (!$rawImg) {
            return asset('images/pizza-banner.jpg');
        }

        if (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
            return $rawImg;
        }

        $candidates = [
            'image/' . $rawImg,
            'images/' . $rawImg,
            'storage/' . $rawImg,
            'uploads/' . $rawImg,
            $rawImg,
        ];

        foreach ($candidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return asset('images/pizza-banner.jpg');
    }
}