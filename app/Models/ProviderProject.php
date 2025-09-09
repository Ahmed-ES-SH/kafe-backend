<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProviderProject extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'likes_number',
        'views_number',
        'category_id',
        'provider_id',
        'review_link',
        'launch_date'
    ];


    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProviderProjectImage::class, 'project_id');
    }


    public function keywords()
    {
        return $this->hasMany(ProviderProjectKeyword::class, 'project_id');
    }


    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(TechnologiesUsed::class, 'provider_project_technologies', 'project_id', 'technology_id')
            ->withTimestamps();
    }
}
