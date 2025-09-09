<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTechnology extends Model
{
    protected $fillable = ['order_id', 'technology_id'];

    protected $table = 'order_technologies';
}
