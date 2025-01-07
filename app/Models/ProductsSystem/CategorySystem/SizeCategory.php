<?php

namespace App\Models\ProductsSystem\CategorySystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SizeCategory
 *
 * Represents a category for grouping related size options.
 * A SizeCategory can have multiple SizeOptions.
 */
class SizeCategory extends Model
{
    use HasFactory;

    protected $fillable = ['size_category_name'];


    /**
     * Relationship: SizeCategory has many SizeOptions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
        //     SizeCategory ↔ SizeOption:
        // A size category can have many size options.
    public function sizeOptions()
    {
        return $this->hasMany(SizeOption::class);
    }
}
