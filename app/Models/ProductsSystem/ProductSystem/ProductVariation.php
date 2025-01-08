<?php

namespace App\Models\ProductsSystem\ProductSystem;

use App\Models\ProductsSystem\CategorySystem\SizeOption;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsSystem\ProductSystem\ProductVariationFactory> */
    use HasFactory;

    protected $fillable = [
        'product_item_id',
        'size_option_id',
    ];

    /**
     * Get the product item that owns the variation.
     */
    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }

    /**
     * Get the size option associated with the product variation.
     */
    public function sizeOption()
    {
        return $this->belongsTo(SizeOption::class);
    }
}
