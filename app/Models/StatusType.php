<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusType extends Model
{

    protected $guarded  = ['*'];


    /*******************************************************************************
                                    RELATIONS
    *******************************************************************************/

    // A StatusType HasMany Statuses
    public function statuses(): HasMany
    {
        return $this->hasMany(Status::class);
    }
}
