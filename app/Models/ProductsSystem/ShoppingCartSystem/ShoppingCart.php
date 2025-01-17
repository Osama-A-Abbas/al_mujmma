<?php

namespace App\Models\ProductsSystem\ShoppingCartSystem;

use App\Models\Market;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingCart extends Model
{
    /** @use HasFactory<\Database\Factories\ShoppingCartSystem\ShoppingCartFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'market_id',
        'status_id',
        'cart_total'
    ];

    /**
     * Relationships
     */

    // A shopping cart belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A shopping cart belongs to a market
    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    // A shopping cart has a status
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    // A shopping cart has many items
    public function shoppingCartItems()
    {
        return $this->hasMany(ShoppingCartItem::class);
    }
}
