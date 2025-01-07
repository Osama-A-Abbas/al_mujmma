<?php

namespace App\Services\ProductsSystem\SizeOption;

use App\Models\ProductsSystem\SizeOption;

class ShowSizeOption
{
    public function execute($size_option_id)
    {
        try {
            $sizeOption = SizeOption::findOrFail($size_option_id);

            return response()->json([
                'success' => true,
                'data' => $sizeOption,
            ],  200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Size Option not found.'], 404);
        }
    }
}
