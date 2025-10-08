<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TechnologiesUsed extends Model
{
    protected $fillable = ['title', 'category_id'];

    protected $table = 'technologies_useds';


    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'service_technologies', 'technology_id', 'service_id')
            ->withTimestamps();
    }



    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'required_skills', 'technology_id', 'order_id')
            ->withTimestamps();
    }
}
