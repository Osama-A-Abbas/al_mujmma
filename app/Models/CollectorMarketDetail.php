<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectorMarketDetail extends Model
{

    protected $fillable = [
        'collector_id',
        'market_name',
        'market_branch_name',
        'market_address',
        'proving_document',
    ];
    
    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class, 'collector_id');
    }
}
