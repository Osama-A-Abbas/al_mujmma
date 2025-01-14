<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Status extends Model
{
    protected $guarded  = ['*'];
    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/

    public function status_type(): BelongsTo
    {
        return $this->belongsTo(StatusType::class, 'status_type_id');
    }
    
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function order()
    {
        return $this->hasMany(Order::class);
    }
}
