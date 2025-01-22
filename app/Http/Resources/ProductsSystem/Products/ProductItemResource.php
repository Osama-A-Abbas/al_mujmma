<?php

namespace App\Http\Resources\ProductsSystem\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product_item' => [
                'product_item_id' => $this->id,
                'original_price' => $this->original_price,
                'sale_price' => $this->sale_price,
                'barcode_image' => $this->barcode_image,
                'stock_quantity' => $this->stock_quantity,
                'market_id' => $this->market_id,
                'product_id' => $this->product_id,
                'product_name' => optional($this->product)->product_name, // Handles null case
                'product_description' => optional($this->product)->product_description,
                'product_category_id' => optional($this->product->productCategory)->id,
                'product_category_name' => optional($this->product->productCategory)->category_name,
                'brand_id' => optional($this->product)->brand_id,
            ],
            'product_item_images' => $this->images->map(function ($image) {
                return [
                    'product_item_image_id' => $image->id,
                    'product_item_image' => $image->product_item_image,
                ];
            }),
        ];
    }
}
