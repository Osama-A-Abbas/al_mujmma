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

        $shoppingCart = ShoppingCart::firstOrCreate([
            'user_id' => $user->id,
            'market_id' => $marketId,
            'status_id' => 7, // 7 = opened cart (can add items to it)
        ]);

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

            // Abort creation since the item was updated
            return false; // Return false to prevent new record creation
        }

        // Set the price of the new cart item
        $shoppingCartItem->cart_item_price = $productItem->sale_price;
        $shoppingCartItem->shopping_cart_id = $shoppingCart->id;
        $shoppingCartItem->status_id = 10; // 10 = active
    }

    // public function creating(ShoppingCartItem $shoppingCartItem)
    // {
    //     $user = auth()->user();
    //     $marketId = $shoppingCartItem->productItem->market_id;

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
    //             'status_id' => 7,
    //         ]);
    //     }

    //     // Check stock availability
    //     $productItem = $shoppingCartItem->productItem;
    //     if ($shoppingCartItem->quantity > $productItem->stock_quantity) {
    //         throw new \Exception("Requested quantity exceeds available stock. Available stock: {$productItem->stock_quantity}");
    //     }

    //     // Check for existing cart item
    //     $existingCartItem = ShoppingCartItem::where('shopping_cart_id', $shoppingCart->id)
    //         ->where('product_item_id', $shoppingCartItem->product_item_id)
    //         ->first();

    //     if ($existingCartItem) {
    //         // Update quantity if item already exists
    //         $newQuantity = $existingCartItem->quantity + $shoppingCartItem->quantity;

    //         if ($newQuantity > $productItem->stock_quantity) {
    //             throw new \Exception("Total quantity exceeds available stock. Available stock: {$productItem->stock_quantity}");
    //         }

    //         $existingCartItem->quantity = $newQuantity;
    //         $existingCartItem->save();

    //         // Prevent duplication
    //         throw new \Exception("incremented");
    //     }

    //     // Assign the cart ID to the item
    //     $shoppingCartItem->shopping_cart_id = $shoppingCart->id;
    //     $shoppingCartItem->status_id = 10; // 10 = the product item is active
    // }

    /**
     * Handles the "saved" event for ShoppingCartItem.
     *
     * This method is triggered after a ShoppingCartItem is created or updated.
     * It recalculates the total cost of all items in the associated shopping cart
     * by summing up the price of each cart item multiplied by its quantity.
     *
     * @param ShoppingCartItem $shoppingCartItem The shopping cart item that was saved.
     * @return void
     */
    public function saved(ShoppingCartItem $shoppingCartItem)
    {
        // Retrieve the shopping cart associated with this item
        $shoppingCart = $shoppingCartItem->shoppingCart;

        // Calculate the total cost of the cart
        $cartTotal = $shoppingCart->shoppingCartItems->sum(function ($item) {
            return $item->cart_item_price * $item->quantity;
        });

        // Update and save the cart total
        $shoppingCart->cart_total = $cartTotal;
        $shoppingCart->save();
    }

    /**
     * Handles the "deleted" event for ShoppingCartItem.
     *
     * This method is triggered after a ShoppingCartItem is deleted.
     * It recalculates the total cost of all remaining items in the associated shopping cart
     * by summing up the price of each remaining cart item multiplied by its quantity.
     *
     * @param ShoppingCartItem $shoppingCartItem The shopping cart item that was deleted.
     * @return void
     */
    public function deleted(ShoppingCartItem $shoppingCartItem)
    {
        // Retrieve the shopping cart associated with this item
        $shoppingCart = $shoppingCartItem->shoppingCart;

        // Recalculate the total cost of the remaining cart items
        $cartTotal = $shoppingCart->shoppingCartItems->sum(function ($item) {
            return $item->cart_item_price * $item->quantity;
        });

        // Update and save the cart total
        $shoppingCart->cart_total = $cartTotal;
        $shoppingCart->save();
    }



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
