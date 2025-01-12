<?php

namespace App\Services\ProductsSystem\CategorySystem\SizeCategory;

use App\Models\ProductsSystem\CategorySystem\SizeCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateSizeCategory
{
    public function execute($request)
    {
        try {
            DB::beginTransaction();

            $sizeCategory = SizeCategory::create($request->validated());

            DB::commit();

            return $sizeCategory;
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

}
