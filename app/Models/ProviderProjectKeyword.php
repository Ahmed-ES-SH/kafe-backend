<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderProjectKeyword extends Model
{
    protected $fillable = ['project_id', 'keyword'];

    public function project()
    {
        return $this->belongsTo(ProviderProject::class);
    }
}
