<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Define the table name if it differs from the pluralized model name
    protected $table = 'orders';

    // Mass assignable attributes
    protected $fillable = [
        'user_id',
        'market_id',
        'order_status_id',
        'address_id',
        'transaction_id',
        'order_date',
        'total_amount',
        'payment_method_id',
        'delivery_method',
        'retrieval_otp',
    ];

    /**
     * Define the relationship between Order and User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Define the relationship between Order and Market.
     */
    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    /**
     * Define the relationship between Order and OrderStatus.
     */
    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    /**
     * Define the relationship between Order and Address.
     */
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Define the relationship between Order and Transaction.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    /**
     * Define the relationship between Order and OrderItems.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
