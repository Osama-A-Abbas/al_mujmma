<?php
namespace App\Services\ProductsSystem\CategorySystem\ProductCategory;

use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\Auth;

class DeleteProductCategory
{
    public function execute(int $product_category_id)
    {
        try {
        // Find the Global Category or throw a 404 if not found
        $productCategory = ProductCategory::findOrFail($product_category_id);

        // Collect global category information before deleting
        $categoryInfo = $productCategory;
        // Delete the global category
        $productCategory->delete();

        return [
            'deleted_category_info' => $categoryInfo,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
