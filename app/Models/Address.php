<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Address extends Model
{
    public $timestamps = false;

    use HasFactory;

    // Define any fillable fields if needed
    protected $fillable = [
        'user_id',
        'unit_number',
        'street_number',
        'address_line_1',
        'address_line_2',
        'city',
        'region',
        'postal_code',
        'location_google_maps',
        
    ];

    // Define the belongsTo relationship

    public function user()
    {
        return $this->belongsTo(User::class);  // Address belongs to a User
    }

}
