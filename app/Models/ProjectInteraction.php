<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectInteraction extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'type',
    ];


    public function project()
    {
        return $this->belongsTo(ProviderProject::class, 'project_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
