<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;


    protected $fillable = [
        'title_en',
        'title_ar'
    ];


    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_tag');
    }
}
