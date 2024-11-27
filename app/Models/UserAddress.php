<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_id',
        'is_default',
    ];


    // Relationships

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function addresses(): BelongsTo
    {
        return $this->belongsTo(Address::class,'address_id');
    }
}