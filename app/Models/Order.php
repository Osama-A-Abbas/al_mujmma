<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\OrderObserver;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'id',
        'user_id',
        'market_id',
        'status_id',
        'address_id',
        'transaction_id',
        'order_date',
        'total_amount',
        'payment_method_id',
        'delivery_method',
        'retrieval_otp',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'retrieval_otp' => 'integer',
    ];

    protected $with = ['user', 'market', 'status', 'address', 'transaction'];

    protected static function boot()
    {
        parent::boot();
    
        Order::observe(classes: OrderObserver::class);
    
        static::creating(function ($order) {
            if (is_null($order->order_date)) {
                $order->order_date = now(); // Automatically sets order_date to current timestamp
            }
        });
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
        return $this->belongsTo(Status::class,'status_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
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
        return $this->order_date->format('Y-m-d');
    }

    public function getFormattedTotalAmountAttribute()
    {
        return '$' . number_format($this->total_amount, 2);
    }
}
