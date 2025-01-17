<?php

namespace App\Models\ProductsSystem\ShoppingCartSystem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use App\Models\Status;
use App\Observers\ShoppingCartItemObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingCartItem extends Model
{
    /** @use HasFactory<\Database\Factories\ShoppingCartSystem\ShoppingCartItemFactory> */
    use HasFactory;


    protected static function boot()
    {
        parent::boot();

        ShoppingCartItem::observe(ShoppingCartItemObserver::class);
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'shopping_cart_id',
        'product_item_id',
        'status_id',
        'quantity', // quantity of the product item added to the cart
        'cart_item_price',
    ];

    /**
     * Relationships
     */

    // A shopping cart item belongs to a shopping cart
    public function shoppingCart()
    {
        return $this->belongsTo(ShoppingCart::class);
    }

    // A shopping cart item is related to a product item
    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }

    // A shopping cart item has a status
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    // Mutator to set the cart_item_price from the current product item price
    public function setCartItemPriceAttribute($value)
    {
        $this->attributes['cart_item_price'] = $this->productItem->sale_price; // Automatically update from product item
    }
    
}
