<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Collector extends Model
{

    protected $fillable = [
        'user_id',
        'date_of_birth',
        'identification_number',
        'completed_orders',
        'canceled_orders',
        'collector_work_status',
        'collector_market_detail_id',
    ];

    protected $hidden = [
        'user_id',
        'collector_market_detail_id',
    ];
    public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}

    public function collectorMarketDetail(): HasOne
{
    return $this->hasOne(CollectorMarketDetail::class, 'collector_market_detail_id');
}

}
