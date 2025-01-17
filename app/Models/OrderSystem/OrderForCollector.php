<?php

namespace App\Models\OrderSystem;

use App\Models\Collector;
use App\Models\Status;
use Illuminate\Database\Eloquent\Model;

class OrderForCollector extends Model
{
    protected $fillable = [
        'order_id',
        'collector_id',
        'status_id',
        'is_collected'
    ];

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
