<?php

namespace App\Models\ProductsSystem\ProductSystem;

use App\Models\Market;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItem extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsSystem\ProductSystem\ProductItemFactory> */
    use HasFactory;

    protected $fillable = [
        'original_price',
        'sale_price',
        'barcode_image',
        'stock_quantity',
        'market_id',
        'product_id',
    ];

    /**
     * Get the market associated with the product item.
     */
    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    /**
     * Get the product associated with the product item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the variations associated with the product item.
     */
    public function variations()
    {
        return $this->hasMany(ProductSizeVariation::class);
    }

    /**
     * Get the images associated with the product item.
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

   // public function updateStockQuantity($quantity)
}
