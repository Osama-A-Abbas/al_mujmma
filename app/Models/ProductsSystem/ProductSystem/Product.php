<?php

namespace App\Models\ProductsSystem\ProductSystem;

use App\Models\ProductsSystem\CategorySystem\MarketCategory;
use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsSystem\ProductSystem\ProductFactory> */
    use HasFactory;

    // Use this when the table name is different from the model name + laravel convention
    //protected $table = 'your_table_name';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_name',
        'product_description',
        'care_instructions',
        'about',
        // 'market_category_id',
        // 'market_subcategory_id',
        'global_category_id',
        'brand_id',
    ];

    /**
     * Get the brand that owns the product.
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the market category the product belongs to.
     */
    public function marketCategory()
    {
        return $this->belongsTo(MarketCategory::class, 'market_category_id');
    }

    /**
     * Get the market subcategory the product belongs to.
     */
    public function marketSubcategory()
    {
        return $this->belongsTo(MarketSubcategory::class, 'market_subcategory_id');
    }
}
