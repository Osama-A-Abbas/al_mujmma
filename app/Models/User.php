<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\OrderSystem\Order;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;


    protected static function boot()
    {
        parent::boot();

        User::observe(UserObserver::class);
    }


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'otp_generated',
        'otp_entered',
        'otp_expires_at',
        'user_type_id',
        'status_id',
        'wallet_id',
        //'address_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'updated_at',
        'created_at',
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
        ];
    }

    /*******************************************************************************
                                    RELATIONS
     *******************************************************************************/
    // A User belongs to a specific UserType
    public function user_type(): BelongsTo
    {
        return $this->belongsTo(UserType::class);
    }

    // A User HasOne collector
    public function collector(): HasOne
    {
        return $this->hasOne(Collector::class, 'user_id');
    }

    // A User HasOne market
    public function market(): HasOne
    {
        return $this->hasOne(Market::class, 'user_id');
    }

    // A User belongs to a specific Status
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    // One User has many Transactions
    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }

    public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function isAdmin()
    {
        return $this->user_type_id === 4;
    }

    public function isCustomer()
    {
        return $this->user_type_id === 1;
    }

    public function isMarket()
    {
        return $this->user_type_id === 3;
    }
    public function isCollector()
    {
        return $this->user_type_id === 2;
    }
}
