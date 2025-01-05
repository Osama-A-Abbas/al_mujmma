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
        'street_number', 
        'unit_number', 
        'address_line_1', 
        'address_line_2', 
        'location_google_maps', 
        'postal_code', 
        'is_primary'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
