<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Observers\WalletObserver;

class Wallet extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();

        Wallet::observe(WalletObserver::class);
    }

    protected $fillable = [
        'user_id',
        'balance'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
