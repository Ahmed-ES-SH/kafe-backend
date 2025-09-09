<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderSkill extends Model
{
    protected $fillable = [
        'provider_id',
        'skill_name',
        'level',
        'years_experience',
        'certified',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}
