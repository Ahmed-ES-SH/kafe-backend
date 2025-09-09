<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'item_type',
        'service_id',
    ];



    /**
     * 🔗 علاقة المفضلة بالمستخدم
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔗 علاقة المفضلة بطلب (Order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * 🔗 علاقة المفضلة بخدمة (Service)
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
