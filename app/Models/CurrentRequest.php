<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentRequest extends Model
{
    protected $fillable = [
        'service_id',
        'order_id',
        'buyer_id',
        'seller_id',
        'amount',
        'commission',
        'commission_type',
        'net_amount',
        'status',
        'delivered_at',
        'completed_at',
        'cancelled_at',
    ];


    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function order()
    {
        return $this->belongsTo(Service::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
