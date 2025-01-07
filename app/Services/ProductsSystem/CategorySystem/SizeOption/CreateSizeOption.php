<?php

namespace App\Services\ProductsSystem\CategorySystem\SizeOption;

use App\Models\ProductsSystem\CategorySystem\SizeOption;
use Illuminate\Support\Facades\DB;


class CreateSizeOption
{
    public function execute($request)
    {
        try {
            DB::beginTransaction();

            $sizeOption = SizeOption::create($request->validated());

            DB::commit();

            return $sizeOption;
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

}
