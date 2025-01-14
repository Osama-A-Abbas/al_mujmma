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
            'market_name' => $this->market->name,
            'market_branch' => $this->market->branch,
            'status_id' => $this->status_id,
            ],
            'items' =>[
                'cart_item_id' => $this->shoppingCartItems->id,
                'cart_item_quantity' => $this->shoppingCartItems->quantity,
                'cart_item_name' => $this->shoppingCartItems->productItem->Product->product_name,
                'cart_item_original_price' => $this->shoppingCartItems->productItem->original_price,
                'cart_item_sale_price' => $this->shoppingCartItems->productItem->sale_price,
            ]
        ];
    }
}
