<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceTechnology extends Model
{

    protected $fillable = ['service_id', 'technology_id'];

    protected $table = 'service_technologies';
}
