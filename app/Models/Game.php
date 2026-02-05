<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'currency',
        'base_price', 'discount_percentage', 'image_url', 
        'is_featured', 'is_active'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getDiscountedPriceAttribute()
    {
        if ($this->discount_percentage > 0) {
            return $this->base_price - ($this->base_price * $this->discount_percentage / 100);
        }
        return $this->base_price;
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp' . number_format($this->discounted_price, 0, ',', '.');
    }
}
