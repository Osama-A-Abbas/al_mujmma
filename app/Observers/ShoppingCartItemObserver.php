<?php

namespace App\Observers;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;

class ShoppingCartItemObserver
{

    public function creating(ShoppingCartItem $shoppingCartItem)
    {
        $user = auth()->user();
        $marketId = $shoppingCartItem->productItem->market_id;

        // Check for active cart
        $shoppingCart = ShoppingCart::where('user_id', $user->id)
            ->where('market_id', $marketId)
            ->where('status_id', 7) // 7 = opened cart (can add items to it)
            ->first();

        // Create new cart if none exists
        if (!$shoppingCart) {
            $shoppingCart = ShoppingCart::create([
                'user_id' => $user->id,
                'market_id' => $marketId,
                'status_id' => 7,
            ]);
        }

        // Check stock availability
        $productItem = $shoppingCartItem->productItem;
        if ($shoppingCartItem->quantity > $productItem->stock_quantity) {
            throw new \Exception("Requested quantity exceeds available stock. Available stock: {$productItem->stock_quantity}");
        }

        // Check for existing cart item
        $existingCartItem = ShoppingCartItem::where('shopping_cart_id', $shoppingCart->id)
            ->where('product_item_id', $shoppingCartItem->product_item_id)
            ->first();

        if ($existingCartItem) {
            // Update quantity if item already exists
            $newQuantity = $existingCartItem->quantity + $shoppingCartItem->quantity;

            if ($newQuantity > $productItem->stock_quantity) {
                throw new \Exception("Total quantity exceeds available stock. Available stock: {$productItem->stock_quantity}");
            }

            $existingCartItem->quantity = $newQuantity;
            $existingCartItem->save();

            // Prevent duplication
            throw new \Exception("incremented");
        }

        // Assign the cart ID to the item
        $shoppingCartItem->shopping_cart_id = $shoppingCart->id;
        $shoppingCartItem->status_id = 10; // 10 = the product item is active
    }


    // public function creating(ShoppingCartItem $shoppingCartItem)
    // {
    //     $user = auth()->user();
    //     $marketId = $shoppingCartItem->productItem->market_id; // Assuming `productItem` relation exists

    //     // Check for active cart
    //     $shoppingCart = ShoppingCart::where('user_id', $user->id)
    //         ->where('market_id', $marketId)
    //         ->where('status_id', 7) // 7 = opened cart (can add items to it)
    //         ->first();

    //     // Create new cart if none exists
    //     if (!$shoppingCart) {
    //         $shoppingCart = ShoppingCart::create([
    //             'user_id' => $user->id,
    //             'market_id' => $marketId,
    //             'status_id' => 7, // 7 = opened cart (can add items to it)
    //         ]);
    //     }

    //     // Check for existing product item in the cart
    //     $existingCartItem = ShoppingCartItem::where('shopping_cart_id', $shoppingCart->id)
    //         ->where('product_item_id', $shoppingCartItem->product_item_id)
    //         ->first();

    //     if ($existingCartItem) {
    //         // Increment quantity if the item already exists
    //         $existingCartItem->quantity += $shoppingCartItem->quantity;
    //         $existingCartItem->save();

    //         // Prevent the observer from creating a new record
    //         throw new \Exception('incremented');
    //     } else {
    //         // Assign the cart ID to the new item
    //         $shoppingCartItem->shopping_cart_id = $shoppingCart->id;
    //         $shoppingCartItem->status_id = 10; // 10 = the product item is active. 11 = removed, 12 = checked out
    //     }
    // }

    // public function creating(ShoppingCartItem $shoppingCartItem)
    // {
    //     $user = auth()->user();
    //     //$marketId = $shoppingCartItem->product->market_id; // Assuming `product` relation exists
    //     $marketId = $shoppingCartItem->productItem->market_id; // Assuming `product` relation exists

    //     // Check for active cart
    //     $shoppingCart = ShoppingCart::where('user_id', $user->id)
    //         ->where('market_id', $marketId)
    //         ->where('status_id', 7) // 7 = opened cart (can add items to it)
    //         ->first();

    //     // Create new cart if none exists
    //     if (!$shoppingCart) {
    //         $shoppingCart = ShoppingCart::create([
    //             'user_id' => $user->id,
    //             'market_id' => $marketId,
    //             'status_id' => 7, //7 = opened cart (can add items to it)
    //         ]);
    //     }

    //     // Assign the cart ID to the item
    //     $shoppingCartItem->shopping_cart_id = $shoppingCart->id;
    //     $shoppingCartItem->status_id = 10; // 10 = the product item is active. 11 = removed, 12 = checked out
    // }
    /**
     * Handle the ShoppingCartItem "created" event.
     */
    public function created(ShoppingCartItem $shoppingCartItem): void
    {
        //
    }

    /**
     * Handle the ShoppingCartItem "updated" event.
     */
    public function updated(ShoppingCartItem $shoppingCartItem): void
    {
        //
    }

    /**
     * Handle the ShoppingCartItem "deleted" event.
     */
    public function deleted(ShoppingCartItem $shoppingCartItem): void
    {
        //
    }

    /**
     * Handle the ShoppingCartItem "restored" event.
     */
    public function restored(ShoppingCartItem $shoppingCartItem): void
    {
        //
    }

    /**
     * Handle the ShoppingCartItem "force deleted" event.
     */
    public function forceDeleted(ShoppingCartItem $shoppingCartItem): void
    {
        //
    }
}
