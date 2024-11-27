<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Collector extends Model
{
    use HasFactory; // enable factory for this model


    //fillable fields that can be mass assigned from the request
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'identification_number',
        'work_prove_document',
        'identification_card_document',
        'market_id',
        'completed_orders',
        'canceled_orders',
        'is_ready_to_collect', // True => receive orders, False => does not receive orders
    ];


    //hidden fields that won't be returned
    protected $hidden = [
        //'user_id',
        // 'identification_number',
        //'identification_card_document',
        //'work_prove_document',


    ];

    protected $casts = [
        'is_ready_to_collect' => 'boolean', // true - false
    ];

    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/
    // A Collector belongs to one specific User
    public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}


    public function market(): BelongsTo
{
    return $this->belongsTo(Market::class, 'market_id');
}

}
//UPDATED HEREERERE
