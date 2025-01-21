<?php

namespace App\Models\OrderSystem;

use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'order_id',
        'status_id', // 20 = in_transit, 21 = delivered
        'delivery_date',
        'delivery_fee',
        'delivery_service_provider_id',
        'delivery_requires_collection'
    ];

    // Relations
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function serviceProvider()
    {
        return $this->belongsTo(DeliveryServiceProvider::class, 'delivery_service_provider_id');
    }

    // Accessor for delivery_date
    // public function getDeliveryDateAttribute($value)
    // {
    //    // return Carbon::parse($value)->diffForHumans();
    // }

    // // Mutator for delivery_fee
    // public function setDeliveryFeeAttribute($value)
    // {
    //    // $this->attributes['delivery_fee'] = round($value, 2);
    // }
}
