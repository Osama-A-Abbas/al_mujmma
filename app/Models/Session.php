<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $fillable = [
        'user_id',
        'user_type_id',
        'status',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity',
       // 'expires_at' // check later if needed
    ];

    /**
     * Get the user that owns the session.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userType()
{
    return $this->belongsTo(UserType::class);
}

    //check later if needed
    // public function isExpired()
    // {
    //     return now()->greaterThan($this->expires_at);
    // }
}
