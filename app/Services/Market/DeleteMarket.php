<?php
// App\Services\Market\DeleteMarket;
namespace App\Services\Market;

use App\Models\Market;

class DeleteMarket
{
    /**
     * Delete a market by its id.
     *
     * @param int $id The id of the market to delete.
     *
     * @return array The deleted market info and the user who deleted it.
     *               The array contains the following keys:
     *               - authorized: boolean, true if authorized, false otherwise.
     *               - the_deleted_market_info: array, the deleted market information.
     *               - delete_by: array, the user who deleted the market.
     */
    public function execute(int $id)
    {
         // Get the auth user
         $authUser = auth()->user();

        // Find the collector or throw a 404 if not found
        $market = Market::findOrFail($id);

        // Initialize collector information
        $marketInfo = [
            'market_id' => $market->id,
            'market_name'=> $market->market_name,
            'market_branch' => $market->market_branch,
            'commercial_register_number' => $market->commercial_register_number,
        ];

        if (!($authUser->market && $market->id === $authUser->market->id) && !$this->isAdmin($authUser)) {
            return [
                'authorized' => false,
                'message' => 'You are not authorized to delete this market.'
            ];
        }

        // Add user information if related user exists
        if ($market->user) {
            $marketInfo['user'] = $market->user->only(['id', 'email', 'name', 'user_type_id']);
            // Delete the related user
            $market->user->delete();
        }

        // Delete the collector
        $market->delete();

        // Return the collector information
        return [
            'authorized' => true,
            'the_deleted_market_info' => $marketInfo,
            'delete_by' => $authUser->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }

    private function isAdmin($user)
    {
        // '===' is used for strict comparison and returns a *boolean value: true or false*
        return $user->user_type_id === 4 && $user->status_id === 1;
                            // admin && active
    }
}
