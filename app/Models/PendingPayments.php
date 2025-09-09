<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingPayments extends Model
{
    protected $fillable = ['temporary_payment_id', 'data'];
}
