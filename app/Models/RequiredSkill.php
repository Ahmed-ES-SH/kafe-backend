<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequiredSkill extends Model
{
    protected $fillable = ['order_id', 'technology_id'];

    protected $table = 'required_skills';
}
