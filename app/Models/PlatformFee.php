<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformFee extends Model
{
    protected $fillable = [
        'contact_fee',
        'platform_fee',
        'platform_fee_type',
        'client_order_fee',
        'client_order_fee_type',
    ];
}
