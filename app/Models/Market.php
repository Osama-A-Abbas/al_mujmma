<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Market extends Model
{
    //fillable fields that can be mass assigned from the request
    protected $fillable = [
        //'user_id',
        'market_name',
        'market_branch',
        'logo',
        'commercial_register',
        'is_ready_to_receive_orders', // boolean
    ];

    //hidden fields that won't be returned
    protected $hidden = [
        //'user_id',
       // 'commercial_register',
    ];

    protected $casts = [
        'is_ready_to_receive_orders' => 'boolean',
    ];

    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/
    // A Market belongs to one specific User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // A Market HasMany Collectors Through Users
    public function collectors(): HasMany
    {
        return $this->hasMany(Collector::class, 'market_id');
    }


}
