<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable = [
        'name',
        'price',
        'description',
        'discounted_price',
        'stock',
        'category_id',
        'photopath'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the total number of times this food has been ordered
     */
    // public function getOrderCountAttribute()
    // {
    //     return $this->orders()->count();
    // }

    // /**
    //  * Get foods from the same category
    //  */
    // public function getSimilarFoods($limit = 5)
    // {
    //     return static::where('category_id', $this->category_id)
    //         ->where('id', '!=', $this->id)
    //         ->with('category')
    //         ->limit($limit)
    //         ->get();
    // }

    // /**
    //  * Scope to get popular foods
    //  */
    // public function scopePopular($query, $limit = 10)
    // {
    //     return $query->withCount('orders')
    //         ->orderBy('orders_count', 'desc')
    //         ->limit($limit);
    // }

    // /**
    //  * Scope to get trending foods (recent orders)
    //  */
    // public function scopeTrending($query, $limit = 10)
    // {
    //     $thirtyDaysAgo = now()->subDays(30);

    //     return $query->withCount(['orders' => function ($q) use ($thirtyDaysAgo) {
    //         $q->where('created_at', '>=', $thirtyDaysAgo);
    //     }])
    //         ->orderBy('orders_count', 'desc')
    //         ->limit($limit);
    // }
}
