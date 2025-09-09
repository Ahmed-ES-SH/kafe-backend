<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{

    protected $fillable = [
        "title",
        "description",
        "image",
        "category_id",
        "location",
        "is_location_available",
        "user_id",
        "min_budget",
        "max_budget",
        "price_determined",
        "duration_determined",
        "is_physical",
        'closed_at',
        'deadline',
        "status",
        "is_public",
    ];


    protected $casts = [
        'location' => 'array',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function images()
    {
        return $this->hasMany(OrderImage::class);
    }


    // 🔁 الطلب يمكن أن يحتوي على عدة عروض
    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }


    // 🔁 الطلب يمكن أن يحتوي على عدة عروض
    public function order_additionals_detaile()
    {
        return $this->hasMany(OrderAdditionalsDetaile::class);
    }


    public function technologies()
    {
        return $this->belongsToMany(TechnologiesUsed::class, 'order_technologies', 'order_id', 'technology_id');
    }


    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Keyword::class, 'order_tags');
    }


    public function keywords()
    {
        return $this->hasMany(OrderKeyword::class, 'order_id');
    }




    public function scopeSimilarTo($query, Order $order)
    {
        return $query->where('category_id', $order->category_id)
            ->where('status', 'open_for_offers')
            ->where('is_public', true)
            ->where('id', '!=', $order->id)
            ->latest()
            ->limit(6);
    }
}
