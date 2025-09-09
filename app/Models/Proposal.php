<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;


    protected $fillable = [
        "order_id",
        "user_id",
        "description",
        "price",
        "delivery_time",
        "status",
        "decision_at",
    ];


    // 🔁 كل عرض ينتمي إلى طلب
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // 🔁 كل عرض ينتمي إلى مقدم خدمة (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
