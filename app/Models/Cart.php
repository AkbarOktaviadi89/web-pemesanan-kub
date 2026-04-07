<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->product->discounted_price_per_gram * $item->quantity;
        });
    }

    public function getTotalWeightAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->quantity;
        });
    }

    public function getTotalItemsAttribute()
    {
        return $this->items->count();
    }
}
