<?php

namespace App\Models\OrderSystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use App\Models\Status;

class OrderItem extends Model
{
    use HasFactory;

    // Define the table name if it differs from the pluralized model name
    //protected $table = 'order_items';

    // Mass assignable attributes
    protected $fillable = [
        'order_id',
        'product_item_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * Define the relationship between OrderItem and Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Define the relationship between OrderItem and ProductItem.
     */
    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    // Mutator for total_price
    // public function setTotalPriceAttribute()
    // {
    //     //$this->attributes['total_price'] = $this->attributes['quantity'] * $this->attributes['unit_price'];
    // }
}
