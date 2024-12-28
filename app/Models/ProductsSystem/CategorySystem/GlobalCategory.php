<?php

namespace App\Models\ProductsSystem\CategorySystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;
/**
 * The GlobalCategory model represents the globally available categories
 * that can be referenced by markets. These categories are consistent
 * across all markets and help maintain a unified structure.
 *
 * Attributes:
 * - `name`: The name of the global category.
 * - `description`: A brief explanation of what the category encompasses.
 * - `image`: The image associated with the global category for display purposes.
 *
 * Relationships:
 * - Can be associated with multiple `MarketCategory` instances.
 */

 // The global categories can only be added by the admin. or manually by seeders ‼‼‼
class GlobalCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'image'];

    public function marketCategories()
    {
        return $this->hasMany(MarketCategory::class);
    }
}
