<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAddon extends Model
{
    protected $fillable = [
        "title",
        "description",
        "price",
        "extra_days",
        "service_id",
    ];


    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
