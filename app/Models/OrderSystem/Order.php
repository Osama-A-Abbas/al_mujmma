<?php

namespace App\Models\OrderSystem;

use App\Models\Address;
use App\Models\Market;
use App\Models\PaymentMethod;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use App\Models\Status;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\OrderObserver;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'user_id', //from *auth*
        'market_id', // from *request*

        //16 = pending, 17 = processed, 18 shipped, 19 = delivered
        'status_id', // *backend, manually set*

        'address_id', // from *request*
        'transaction_id', // *transaction service*, not needed for now couz we have wallet payment only
        'payment_method_id', // from *request*, but only wallet for now = 3
        'arrival_date',  // from the backend

        // mostly from *delivery service*, total_amount = cart_total + delivery_fee
        // cart_total is from shopping_carts table, delivery_fee is from delivery table
        'total_amount', // *backend*

        'receiving_method', // from request, enum: ['self_pickup', 'delivery']

        // check the markets table attribute: 'has_active_collectors'
        // it is needed to determine the state of the API sent to the delivery service
        // in deliveries table: 'delivery_requires_collection' , T | F based on this
        //'market_has_collector',  // *backend*,
        'is_collector_available',
       // 'self_pickup_requires_collector', // *backend* not sure how to use it

       // 'delivery_requires_collection', // *backend* not sure how to use it

        'retrieval_otp', // *backend* from otp service
        'retrieval_otp_expires_at', // *backend* from otp service
    ];

    protected $casts = [
        //'order_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'retrieval_otp' => 'integer',
    ];

    protected $with = ['user', 'market', 'status', 'address', 'transaction'];

    protected static function boot()
    {
        parent::boot();

        Order::observe(classes: OrderObserver::class);

        // static::creating(function ($order) {
        //     if (is_null($order->order_date)) {
        //         $order->order_date = now(); // Automatically sets order_date to current timestamp
        //     }
        // });
    }


    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shoppingCart()
    {
        return $this->belongsTo(ShoppingCart::class, 'shopping_cart_id');
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $statusId)
    {
        return $query->where('order_status_id', $statusId);
    }

    // Accessors
    public function getFormattedOrderDateAttribute()
    {
        return $this->arrival_date->format('Y-m-d');
    }

    public function getFormattedTotalAmountAttribute()
    {
        return '$' . number_format($this->total_amount, 2);
    }

    // Accessor for order_date
    public function getOrderDateAttribute($value)
    {
        return Carbon::parse($value)->format('M d, Y H:i');
    }

    // Accessor for total_amount
    public function getTotalAmountAttribute($value)
    {
        return number_format($value, 2);
    }
}
