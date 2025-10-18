<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $fillable = [
        'title_en',
        'title_ar',
        'image',
        'parent_id',
        'bg_color',
        'icon_name',
        "is_active",
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
