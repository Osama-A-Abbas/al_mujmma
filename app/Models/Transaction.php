<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Observers\TransactionObserver;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'id',
        //'order_id',
        'user_id',
        'transaction_type_id',
        'status_id',
        'payment_method_id',
        'amount',
        'discount',
        'description',
    ];
    protected $casts = [
        'transaction_date' => 'datetime',
    ];


    protected static function boot()
    {
        parent::boot();

        Transaction::observe(classes: TransactionObserver::class);

        static::creating(function ($transaction) {
            if (is_null($transaction->transaction_date)) {
                $transaction->transaction_date = now();
            }
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // One Transaction belongsTo transaction type
    public function transactionType()
    {
        return $this->belongsTo(TransactionType::class);
    }

    // One Transactions belongsTo status
    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    // public function order()
    // {
    //     return $this->hasOne(Order::class, 'transaction_id');
    // }
}
