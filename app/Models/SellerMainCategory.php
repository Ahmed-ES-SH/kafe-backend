<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerMainCategory extends Model
{
    protected $fillable = ['user_id', 'category_id'];


    public function Seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
