<?php

namespace App\Http\Resources\ProductsSystem\ShoppingCart;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShoppingCartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'shopping_cart_info' => [
                'id' => $this->id,
                'user_id' => $this->user_id,
                'market_id' => $this->market_id,
                'market_name' => $this->market->market_name,
                'market_branch' => $this->market->market_branch,
                'status_id' => $this->status_id,
                'cart_total' => $this->cart_total,
            ],

            'shopping_cart_items' => $this->shoppingCartItems->map(function ($cartItem) {
                return [
                    'shopping_cart_item_id' => $cartItem->id,
                    'shopping_cart_item_quantity' => $cartItem->quantity,
                    'shopping_cart_item_price' => $cartItem->cart_item_price,

                    // Product Item details
                    'product_item' => [
                        'product_id' => $cartItem->productItem->id,
                        'stock_quantity' => $cartItem->productItem->stock_quantity,
                        'original_price' => $cartItem->productItem->original_price,
                        'sale_price' => $cartItem->productItem->sale_price,

                        // Product details
                        'product' => [
                            'product_id' => $cartItem->productItem->product->id,
                            'product_name' => $cartItem->productItem->product->product_name,
                            'product_description' => $cartItem->productItem->product->product_description,
                            'care_instructions' => $cartItem->productItem->product->care_instructions,
                            'brand' => [
                                'id' => $cartItem->productItem->product->brand->id,
                                'brand_name' => $cartItem->productItem->product->brand->brand_name,
                                'brand_logo' => $cartItem->productItem->product->brand->brand_logo,
                            ],
                            // Category Details
                            'category' => [
                                'category_id' => $cartItem->productItem->product->productCategory->id,
                                'category_name' => $cartItem->productItem->product->productCategory->category_name,
                                'category_description' => $cartItem->productItem->product->productCategory->category_description,
                                'category_image' => $cartItem->productItem->product->productCategory->category_image,
                            ],
                        ],

                        // Product Images
                        'images' => $cartItem->productItem->images->map(function ($image) {
                            return [
                                'image_id' => $image->id,
                                'image_url' => $image->product_item_image,
                            ];
                        }),
                    ],
                ];
            }),
        ];
    }
}
