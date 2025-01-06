<?php

namespace App\Models\ProductsSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;
use App\Models\ProductsSystem\SizeCategory;

// What Does category_name Represent?
// category_name is simply the name of the category itself. For example:
// "Electronics"
// "Clothing"
// "Shoes"
// It does not represent a parent or subcategory directly. However, it becomes part of the hierarchical structure when paired with the parent_category_id.

// Hierarchical Structure: Parent and Subcategories
// The parent_category_id field determines the relationship between categories:

// Top-Level Categories (No Parent):

// These are categories where parent_category_id is null.
// Example: "Electronics", "Clothing".
// Subcategories (Child Categories):

// These are categories where parent_category_id is set to the id of another category.
// Example:
// "Laptops" → Subcategory of "Electronics".
// "Men's Clothing" → Subcategory of "Clothing".
// How to Handle This Model
// Creating a Parent Category:

// Create a ProductCategory where parent_category_id is null.
// Creating a Subcategory:

// Create a ProductCategory and set the parent_category_id to the id of the parent category.
// Accessing Relationships:

// Get a Category's Parent: Use $category->parentCategory.
// Get a Category's Subcategories: Use $category->subCategories.

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_name',
        'category_description',
        'category_image',
        'size_category_id',
        'parent_category_id'
    ];

    public function sizeCategory()
    {
        return $this->belongsTo(SizeCategory::class);
    }


    //     ProductCategory:
    // Supports hierarchical categories via parentCategory and subCategories.
    // Links to a size category.
    public function parentCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_category_id');
    }

    public function subCategories()
    {
        return $this->hasMany(ProductCategory::class, 'parent_category_id');
    }
}
