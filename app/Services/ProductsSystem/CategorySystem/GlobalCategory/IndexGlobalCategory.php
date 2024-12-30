<?php

namespace App\Services\ProductsSystem\CategorySystem\GlobalCategory;

use App\Http\Resources\ProductsSystem\GlobalCategory\GlobalCategoryResource;
use App\Models\ProductsSystem\CategorySystem\GlobalCategory;
use Illuminate\Support\Facades\Log;

class IndexGlobalCategory
{
    public function execute()
    {
        $globalCategories = GlobalCategory::all();

        return GlobalCategoryResource::collection($globalCategories);
    }
}
