<?php
// use App\Services\ProductsSystem\ProductSystem\Brand\IndexBrand;
namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use App\Http\Requests\ProductsSystem\ProductSystem\Brand\CreateBrandRequest;

class IndexBrand
{
    public function execute()
    {
        return Brand::paginate(10);
    }
}
