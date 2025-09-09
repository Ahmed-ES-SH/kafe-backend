<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderProjectImage extends Model
{
    protected $fillable = [
        'image',
        'project_id',
    ];

    public function project()
    {
        return  $this->belongsTo(ProviderProject::class, 'project_id');
    }
}
