<?php

namespace App\Models\ProductsSystem\ProductSystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsSystem\ProductSystem\ProductImageFactory> */
    use HasFactory;

    protected $fillable = [
        'product_item_id',
        'product_item_image',
    ];

    /**
     * Get the product item associated with the image.
     */
    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }
}
