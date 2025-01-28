<?php

namespace App\Models\OrderSystem;

use Illuminate\Database\Eloquent\Model;

// the delivery providers
class DeliveryServiceProvider extends Model
{
    protected $fillable = [
        'delivery_provider_name',
        'api_auth_token',
        'api_url'
    ];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }
}
