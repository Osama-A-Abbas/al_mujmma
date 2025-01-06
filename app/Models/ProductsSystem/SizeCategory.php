<?php

namespace App\Models\ProductsSystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeCategory extends Model
{
    use HasFactory;

    protected $fillable = ['category_name'];


        //     SizeCategory ↔ SizeOption:
        // A size category can have many size options.
    public function sizeOptions()
    {
        return $this->hasMany(SizeOption::class);
    }
}
