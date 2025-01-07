<?php
namespace App\Services\ProductsSystem\CategorySystem\SizeOption;

use App\Models\ProductsSystem\CategorySystem\SizeOption;
use Illuminate\Support\Facades\Auth;

class DeleteSizeOption

{
    public function execute(int $size_option_id)
    {
        try {
        // Find the Global Category or throw a 404 if not found
        $sizeOption = SizeOption::findOrFail($size_option_id);

        // Collect global category information before deleting
        $sizeOptionInfo = $sizeOption;
        // Delete the global category
        $sizeOption->delete();

        return [
            'deleted_category_info' => $sizeOptionInfo,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
