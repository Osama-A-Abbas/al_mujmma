<?php

namespace App\Models;

use App\Models\OrderSystem\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $table = 'payment_methods';

    protected $fillable = [
        'name',
        'description',
        'type',
    ];

    /**
     * Get the orders associated with this payment method.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
