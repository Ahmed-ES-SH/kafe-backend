<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'about',
        'email',
        'password',
        'role',
        'status',
        'failed_attempts',
        'last_login_at',
        'account_type',
        'image',
        'phone',
        'country',
        'gender',
        'birth_date',
        'social_id',
        'social_type',
        'rating',
        'is_signed',
        'location',
        'show_location',
        'email_verified_at',
        'email_verification_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'location' => 'array',
            'skills' => 'array'
        ];
    }



    public function services()
    {
        return $this->hasMany(Service::class);
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }


    // Messages sent by the user
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Messages received by the user
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    // skills about provider
    public function skills()
    {
        return $this->hasMany(ProviderSkill::class, 'provider_id');
    }

    // 🔁 المستخدم لديه عدة عروض (كمقدم خدمة)
    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }



    public function purchases()
    {
        return $this->hasMany(ServicePurchase::class, 'buyer_id');
    }


    public function sales()
    {
        return $this->hasMany(ServicePurchase::class, 'seller_id');
    }


    public function reviews()
    {
        return $this->hasMany(ServiceReview::class, 'user_id');
    }

    public function replys()
    {
        return $this->hasMany(ServiceReviewReply::class, 'provider_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
