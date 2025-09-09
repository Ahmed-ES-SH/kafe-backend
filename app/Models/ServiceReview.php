<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceReview extends Model
{
    protected $fillable = [
        'content',
        'rating',
        'interactions_number',
        'service_id',
        'order_id',
        'user_id',
        'provider_id',
        'purchase_id',
        'recommend_rating',
        'service_quality_rating',
        'communication_rating',
    ];



    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function purchase()
    {
        return $this->belongsTo(ServicePurchase::class, 'purchase_id');
    }

    public function reply()
    {
        return $this->hasMany(ServiceReviewReply::class, 'review_id');
    }
}
