<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserServiceVisibility extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'invoice_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }


    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
