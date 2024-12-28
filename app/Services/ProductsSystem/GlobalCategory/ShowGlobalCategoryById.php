<?php

namespace App\Services\ProductsSystem\GlobalCategory;

use App\Http\Resources\ProductsSystem\GlobalCategory\GlobalCategoryResource;
use App\Models\ProductsSystem\GlobalCategory;

class ShowGlobalCategoryById
{
    public function execute($id)
    {
        $globalCategory = GlobalCategory::findOrFail($id);

        return new GlobalCategoryResource($globalCategory);
    }
}
