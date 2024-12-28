<?php
namespace App\Services\ProductsSystem\CategorySystem\GlobalCategory;

use App\Models\ProductsSystem\CategorySystem\GlobalCategory;
use Illuminate\Support\Facades\Auth;

class DeleteGlobalCategory
{
    public function execute(int $id)
    {
        // Find the Global Category or throw a 404 if not found
        $globalCategory = GlobalCategory::findOrFail($id);

        // Collect global category information before deleting
        $categoryInfo = $globalCategory->only(['id', 'name', 'description', 'image']);

        // Delete the global category
        $globalCategory->delete();

        return [
            'deleted_category_info' => $categoryInfo,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }
}
