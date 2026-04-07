<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'discount_percent',
        'stock',
        'weight',
        'image',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'formatted_price',
        'price_per_gram',
        'price_per_kg',
        'discounted_price_per_gram',
        'discounted_price_per_kg',
        'has_discount',
        'formatted_price_per_gram',
        'formatted_price_per_kg',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }

        return asset('images/placeholder-product.jpg');
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function getPricePerGramAttribute(): float
    {
        $weight = (int) ($this->weight ?: 0);
        if ($weight <= 0) {
            return 0.0;
        }

        return (float) $this->price / $weight;
    }

    public function getPricePerKgAttribute(): float
    {
        return $this->price_per_gram * 1000;
    }

    public function getHasDiscountAttribute(): bool
    {
        return (float) $this->discount_percent > 0;
    }

    public function getDiscountedPricePerGramAttribute(): float
    {
        $discountPercent = (float) $this->discount_percent;
        if ($discountPercent <= 0) {
            return $this->price_per_gram;
        }
        $multiplier = max(0, 1 - ($discountPercent / 100));

        return $this->price_per_gram * $multiplier;
    }

    public function getDiscountedPricePerKgAttribute(): float
    {
        return $this->discounted_price_per_gram * 1000;
    }

    public function getFormattedPricePerGramAttribute(): string
    {
        return 'Rp '.number_format($this->discounted_price_per_gram, 0, ',', '.').'/gram';
    }

    public function getFormattedPricePerKgAttribute(): string
    {
        return 'Rp '.number_format($this->discounted_price_per_kg, 0, ',', '.').'/kg';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    public function decreaseStock($quantity)
    {
        $weight = (int) ($this->weight ?: 0);
        if ($weight <= 0) {
            return;
        }
        $units = (int) ceil(((int) $quantity) / $weight);
        $this->decrement('stock', $units);
    }

    public function increaseStock($quantity)
    {
        $weight = (int) ($this->weight ?: 0);
        if ($weight <= 0) {
            return;
        }
        $units = (int) ceil(((int) $quantity) / $weight);
        $this->increment('stock', $units);
    }

    public function isInStock($quantity = 1)
    {
        $weight = (int) ($this->weight ?: 0);
        if ($weight <= 0) {
            return $this->stock > 0;
        }
        $availableGrams = (int) $this->stock * $weight;

        return $availableGrams >= (int) $quantity;
    }
}
