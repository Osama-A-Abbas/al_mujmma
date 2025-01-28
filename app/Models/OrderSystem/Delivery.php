<?php

namespace App\Models\OrderSystem;

use App\Models\Status;
use Illuminate\Database\Eloquent\Model;

//this model represents a delivery of an order, or more specially a delivery simulation
// 
class Delivery extends Model
{
    protected $fillable = [
        'order_id',
        'status_id', // 20 = in_transit, 21 = delivered
        'delivery_date',
        'delivery_fee',
        'delivery_service_provider_id',
        'delivery_requires_collection',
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

    // Scope for filtering by date range
    public function scopeFilterByDateRange($query, $from, $to)
    {
        return $query->whereBetween('delivery_date', [$from, $to]);
    }

    // Scope for filtering by fee range
    public function scopeFilterByFeeRange($query, $min, $max)
    {
        return $query->whereBetween('delivery_fee', [$min, $max]);
    }
}
