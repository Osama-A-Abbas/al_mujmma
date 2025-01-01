<?php

namespace App\Models\ProductsSystem\CategorySystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * The MarketSubcategory model represents subcategories within a specific
 * category of a market. These allow for further segmentation of products
 * or services under a `MarketCategory`.
 *
 * Attributes:
 * - `name`: The name of the subcategory.
 * - `description`: A detailed explanation of the subcategory.
 * - `image`: A visual representation (image) for the subcategory.
 * - `market_category_id`: Foreign key linking to the parent `MarketCategory`.
 *
 * Relationships:
 * - Belongs to a `MarketCategory`.
 * - Extends the hierarchical structure of categories within a market.
 */

// the market subcategories are also another part of the category system
// they belong to a specific market category and they are ALSO MANAGED BY MARKETS ‼
class MarketSubcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'market_category_id',
        'name',
        'description',
        'image'
    ];

    public function marketCategory()
    {
        return $this->belongsTo(MarketCategory::class);
    }
}
