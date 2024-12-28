<?php

namespace App\Services\ProductsSystem\GlobalCategory;

use App\Http\Resources\ProductsSystem\GlobalCategory\GlobalCategoryResource;
use App\Models\ProductsSystem\GlobalCategory;
use Illuminate\Support\Facades\Log;

class IndexGlobalCategory
{
    public function execute()
    {
        $globalCategories = GlobalCategory::all();

        return GlobalCategoryResource::collection($globalCategories);
    }
}
