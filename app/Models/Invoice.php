<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'order_id',
        'type',
        'invoice_number',
        'amount',
        'paid_at',
    ];


    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }


    public function order()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
