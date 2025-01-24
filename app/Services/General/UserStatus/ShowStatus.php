<?php
// use App\Services\General\UserStatus\ShowStatus;
namespace App\Services\General\UserStatus;

use App\Models\Status;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowStatus
{
    /**
     * Retrieve a shopping cart by ID with role-based access control.
     *
     * @param int $shopping_cart_id
     * @return ShoppingCart|null
     */
    public function execute(int $statusId)
    {
        // $user = auth()->user();

        try {
            // Check if user is a regular customer

            $shoppingCart = Status::with([
                'statusType',
            ])
                ->where('id', $statusId)
                ->firstOrFail();

            return $shoppingCart;

            // Optionally handle other roles if needed
            return null;
        } catch (ModelNotFoundException $e) {
            // Return null if shopping cart is not found
            return null;
        }
    }
}
