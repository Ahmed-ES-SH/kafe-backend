<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Category extends Model
{

    protected $fillable = [
        'title_en',
        'title_ar',
        'image',
        'bg_color',
        'icon_name',
        "is_active"
    ];


    public function services()
    {
        return $this->hasMany(Service::class);
    }


    public function provider_projects()
    {
        return $this->hasMany(ProviderProject::class);
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
