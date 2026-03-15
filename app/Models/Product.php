<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'branch_id',
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'min_stock',
        'rack_location',
        'image',
        'is_active',
        'is_featured',
        'is_best_seller',
        'sold_count',
        'weight',
        'unit'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->where('is_published', true)->avg('rating') ?: 0;
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews()->where('is_published', true)->count();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock && $this->stock > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock === 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock === 0)
            return 'out';
        if ($this->stock <= $this->min_stock)
            return 'low';
        return 'good';
    }

    public function getStockPercentageAttribute(): int
    {
        $max = max($this->min_stock * 3, 50);
        return min(100, (int) (($this->stock / $max) * 100));
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        return 'https://via.placeholder.com/800x800/4CAF50/white?text=' . urlencode($this->name);
    }
}
