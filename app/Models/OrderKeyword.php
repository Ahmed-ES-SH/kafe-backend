<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderKeyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'keyword',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
