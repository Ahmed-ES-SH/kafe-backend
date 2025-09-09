<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class serviceImage extends Model
{

    protected $fillable = [
        'service_id',
        'image',
        'is_main',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
