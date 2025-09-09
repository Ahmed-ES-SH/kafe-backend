<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderProjectTechnology extends Model
{
    protected $fillable = [
        'project_id',
        'technology_id',
    ];

    protected $table = 'provider_project_technologies';


    public function project()
    {
        return $this->belongsTo(ProviderProject::class);
    }
}
