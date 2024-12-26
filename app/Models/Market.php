<?php

namespace App\Models;

use App\Models\ProductsSystem\MarketCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Market extends Model
{
    use HasFactory; // enable factory for this model
    //fillable fields that can be mass assigned from the request
    protected $fillable = [
        'user_id',
        'market_name',
        'market_branch',
        'number_of_collectors',
        'commercial_register_number',
        'commercial_register_document', //file
        'market_logo', //file
        'is_ready_to_receive_orders', // boolean // MUST CREATE A FUNCTION FOR THIS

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


    public function marketCategories()
    {
        return $this->hasMany(MarketCategory::class);
    }
}
