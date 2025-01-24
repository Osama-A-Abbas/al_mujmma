<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateShoppingCartItem
{

    public function execute(int $shopping_cart_item_id, array $data): bool
{
    $user = auth()->user();

    try {
        $shoppingCartItem = ShoppingCartItem::where('id', $shopping_cart_item_id)
            ->whereHas('shoppingCart', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        // Determine the new quantity based on increment or decrement flags
        if (isset($data['increment']) && $data['increment']) {
            $newQuantity = $shoppingCartItem->quantity + $data['quantity'];
        } elseif (isset($data['decrement']) && $data['decrement']) {
            $newQuantity = $shoppingCartItem->quantity - $data['quantity'];

            // Ensure the quantity does not drop below 1
            if ($newQuantity < 1) {
                $newQuantity = 1;
            }
        } else {
            // Replace the quantity by default
            $newQuantity = $data['quantity'];
        }

        // Ensure the new quantity does not exceed stock limits
        if ($newQuantity > $shoppingCartItem->productItem->stock_quantity) {
            throw new \Exception('Requested quantity exceeds available stock.');
        }

        // Update the shopping cart item
        $shoppingCartItem->update([
            'quantity' => $newQuantity,
            'status_id' => $data['status_id'],
        ]);

        return true;

    } catch (ModelNotFoundException $e) {
        return false;
    } catch (\Exception $e) {
        throw new \Exception($e->getMessage());
    }
}


    // public function execute(int $shopping_cart_item_id, array $data): bool
    // {
    //     $user = auth()->user();

    //     try {
    //         // Find the shopping cart item if it belongs to the user's shopping cart
    //         $shoppingCartItem = ShoppingCartItem::where('id', $shopping_cart_item_id)
    //             ->whereHas('shoppingCart', function ($query) use ($user) {
    //                 $query->where('user_id', $user->id);
    //             })
    //             ->firstOrFail();

    //         // Check if increment flag exists and is true
    //         if (isset($data['increment']) && $data['increment']) {
    //             // Increment the quantity
    //             $newQuantity = $shoppingCartItem->quantity + $data['quantity'];
    //         } else {
    //             // Replace the quantity
    //             $newQuantity = $data['quantity'];
    //         }

    //         // Ensure the new quantity does not exceed stock limits
    //         if ($newQuantity > $shoppingCartItem->productItem->stock_quantity) {
    //             throw new \Exception('Requested quantity exceeds available stock.');
    //         }

    //         // Update the shopping cart item
    //         $shoppingCartItem->update([
    //             'quantity' => $newQuantity,
    //             'status_id' => $data['status_id'],
    //         ]);

    //         return true;

    //     } catch (ModelNotFoundException $e) {
    //         return false; // Item not found or doesn't belong to the user
    //     } catch (\Exception $e) {
    //         throw new \Exception($e->getMessage()); // For debugging in case of other errors
    //     }
    // }

}
