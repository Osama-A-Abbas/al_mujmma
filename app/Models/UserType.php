<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserType extends Model
{
    protected $guarded  = ['*'];

    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/

    // A UserType HasMany Users
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
