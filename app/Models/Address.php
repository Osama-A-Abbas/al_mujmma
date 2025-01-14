<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'user_id',
        'country', 
        'city',         
        'region',
        'street_name', 
        'unit_number', 
        'address_line_1', 
        'address_line_2', 
        'location_google_maps', 
        'postal_code', 
        'is_primary'

    ];

    protected static function boot()
    {
        parent::boot();
    
        static::creating(function ($address) {
            // Ensure the first address for a user is always primary
            if ($address->user->addresses()->count() === 0) {
                $address->is_primary = true;
            }
        });
    
        static::created(function ($address) {
            // If `is_primary` is set in the request, make it primary and unset others
            if ($address->is_primary) {
                $address->user->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_primary' => false]);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
