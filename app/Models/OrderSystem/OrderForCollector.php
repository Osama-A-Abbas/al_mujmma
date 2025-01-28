<?php

namespace App\Models\OrderSystem;

use App\Models\Collector;
use App\Models\Status;
use App\Observers\OrderForCollectorObserver;
use Illuminate\Database\Eloquent\Model;

// order for collector, collector is a main user of the system that works in a specific market and collects
// the order's items from the market and perpares them for either self-pickup or delivery
// this model represent the order that the collector will recive and collect
class OrderForCollector extends Model
{
    protected $fillable = [
        'order_id',
        'collector_id',
        'status_id',
        'is_collected',
        'auto_replacement'
    ];

    protected static function boot()
    {
       parent::boot();
       static::observe(OrderForCollectorObserver::class);
    }

    // Relations
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function collector()
    {
        return $this->belongsTo(Collector::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
