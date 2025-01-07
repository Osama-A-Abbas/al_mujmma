<?php
namespace App\Services\ProductsSystem\CategorySystem\SizeCategory;

use App\Models\ProductsSystem\CategorySystem\SizeCategory;
use Illuminate\Support\Facades\Auth;

class DeleteSizeCategory

{
    public function execute(int $size_category_id)
    {
        try {
        // Find the Global Category or throw a 404 if not found
        $sizeCategory = SizeCategory::findOrFail($size_category_id);

        // Collect global category information before deleting
        $sizeCategoryInfo = $sizeCategory;
        // Delete the global category
        $sizeCategory->delete();

        return [
            'deleted_category_info' => $sizeCategoryInfo,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
