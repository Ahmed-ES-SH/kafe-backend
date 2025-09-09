<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'user_id',
        'category_id',
        'price',
        'delivery_time',
        'image',
        'revisions_numbers',
        'status',
        'rating',
        'order',
        'active',
        'orders_count',
        'location',
        'contact_released',
        'contact_fee',
        'platform_fee',
        'platform_fee_type',
        'is_physical'
    ];






    protected $appends = ['can_view'];

    protected $casts = [
        'images' => 'array',
        'addons' => 'array',
        'deleted_addons' => 'array',
        'location' => 'array',
        'deleted_images' => 'array',
    ];


    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function addons()
    {
        return $this->hasMany(ServiceAddon::class);
    }

    public function features()
    {
        return $this->hasMany(ServiceFeature::class);
    }


    public function keywords()
    {
        return $this->hasMany(ServiceKeyword::class);
    }

    public function purchases()
    {
        return $this->hasMany(ServicePurchase::class, 'service_id');
    }


    public function reviews()
    {
        return $this->hasMany(ServiceReview::class, 'service_id');
    }


    public function replys()
    {
        return $this->hasMany(ServiceReviewReply::class, 'service_id');
    }


    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(TechnologiesUsed::class, 'service_technologies', 'service_id', 'technology_id')
            ->withTimestamps();
    }


    public function visibilities()
    {
        return $this->hasMany(UserServiceVisibility::class, 'service_id');
    }


    public function getCanViewAttribute()
    {
        // هنا لازم نوصل الـ user_id، ممكن من request أو auth
        $userId = request()->get('user_id');

        // Digital services → always true
        if (!$this->is_physical) {
            return true;
        }

        // Physical service + no user → false
        if (!$userId) {
            return false;
        }

        return $this->visibilities()
            ->where('user_id', $userId)
            ->whereNotNull('invoice_id')
            ->exists();
    }


    public function canBeViewedBy($userId = null)
    {
        // Use passed userId or fallback to authenticated user
        $userId = $userId;

        if (!$userId) {
            return false; // no logged-in user
        }

        return UserServiceVisibility::where('user_id', $userId)
            ->where('service_id', $this->id)
            ->exists();
    }
}
