<?php

namespace App\Models\ProductsSystem\CategorySystem;

use App\Models\Market;
use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * The MarketCategory model represents a category specific to a particular market.
 * Markets can customize these categories based on their preferences or modify
 * them while still referencing a global category as a base.
 *
 * Attributes:
 * - `name`: The name of the category specific to the market.
 * - `description`: A detailed explanation of the category's offerings in the market.
 * - `image`: A visual representation (image) for the category in the market.
 * - `market_id`: Foreign key linking to the market owning this category.
 * - `global_category_id`: Foreign key linking to the global category (optional).
 *
 * Relationships:
 * - Belongs to a `Market`.
 * - Optionally references a `GlobalCategory` for standardization.
 */

 // This model represents a category specific to a market, they can be created and managed by markets
 // and they belong to a global category for standardization ‼‼
class MarketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'market_id',
        'global_category_id',
        'name',
        'description',
        'image',
        'is_active',
    ];


    public function globalCategory()
    {
        //return $this->belongsTo(GlobalCategory::class);
    }


    public function market()
    {
        return $this->belongsTo(Market::class);
    }


    public function subcategories()
    {
        return $this->hasMany(MarketSubcategory::class);
    }
}
