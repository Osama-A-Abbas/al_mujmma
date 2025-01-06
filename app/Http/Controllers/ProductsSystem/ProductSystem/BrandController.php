<?php
//app\Http\Controllers\ProductsSystem\ProductSystem\BrandController.php
namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;

use App\Services\ProductsSystem\ProductSystem\Brand\CreateBrand;
use App\Services\ProductsSystem\ProductSystem\Brand\DeleteBrand;
use App\Services\ProductsSystem\ProductSystem\Brand\IndexBrand;
use App\Services\ProductsSystem\ProductSystem\Brand\ShowBrand;
use App\Services\ProductsSystem\ProductSystem\Brand\UpdateBrand;

use App\Http\Requests\ProductsSystem\ProductSystem\Brand\CreateBrandRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\Brand\UpdateBrandRequest;

use Illuminate\Http\Request;

class BrandController extends Controller
{
    protected $createBrand;
    protected $deleteBrand;
    protected $indexBrand;
    protected $showBrand;
    protected $updateBrand;

    public function __construct(
        CreateBrand $createBrand,
        DeleteBrand $deleteBrand,
        IndexBrand $indexBrand,
        ShowBrand $showBrand,
        UpdateBrand $updateBrand
    )
    {
        $this->createBrand = $createBrand;
        $this->deleteBrand = $deleteBrand;
        $this->indexBrand = $indexBrand;
        $this->showBrand = $showBrand;
        $this->updateBrand = $updateBrand;

    }
    public function index()
    {
        return $this->indexBrand->execute();
    }

    public function store(CreateBrandRequest $request)
    {
        return $this->createBrand->execute($request);
    }

    public function show(Request $request)
    {     //show a market subcategory by the subcategory_id
        return $this->showBrand->execute($request);
    }


    // public function filter(Request $request){
    //     return $this->showMarketSubcategory->filter($request);
    // }



    public function update(UpdateBrandRequest $request, int $brand_id)
    {
        return $this->updateBrand->execute($request, $brand_id);
    }

    public function destroy(int $brand_id)
    {
      return $this->deleteBrand->execute($brand_id);
    }
}
