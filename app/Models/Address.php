<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    public $timestamps = false;

    use HasFactory;

    // Define any fillable fields if needed
    protected $fillable = [
        'unit_number',
        'street_number',
        'address_line_1',
        'address_line_2',
        'city',
        'region',
        'postal_code',
        'location_google_maps',
    ];


    public function userAddresses(): HasMany
    {
        return $this->hasMany(UserAddress::class, 'address_id'); //how to create join or bifet user addresses see it 
    }
}
