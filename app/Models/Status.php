<?php

namespace App\Models;

use App\Models\OrderSystem\Delivery;
use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderForCollector;
use App\Models\OrderSystem\OrderItem;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Status extends Model
{
    protected $guarded  = ['*'];
    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/

    public function statusType(): BelongsTo
    {
        return $this->belongsTo(StatusType::class, 'status_type_id');
    }

    public function transactions()
    {
        return $this->belongsTO(Transaction::class);
    }
    public function order()
    {
        return $this->belongsTO(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTO(OrderItem::class);
    }
    public function user()
    {
        return $this->belongsTO(User::class);
    }

    public function shoppingCart()
    {
        return $this->belongsTO(ShoppingCart::class);
    }
    public function shoppingCartItems()
    {
        return $this->belongsTO(ShoppingCartItem::class);
    }

    public function orderForCollector()
    {
        return $this->belongsTO(OrderForCollector::class);
    }
    public function delivery()
    {
        return $this->belongsTO(Delivery::class);
    }


}
