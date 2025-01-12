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
use App\Http\Requests\ProductsSystem\ProductSystem\Brand\FilterBrandRequest;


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

    public function index(FilterBrandRequest $request)
    {
        try {
            // Get per_page separately, with a default of 20
            $perPage = $request->input('per_page', 20);

            // Exclude per_page from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexBrand->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }

    }
    public function store(CreateBrandRequest $request)
    {
        return $this->createBrand->execute($request);
    }

    public function show(int $brand_id)
    {   
        return $this->showBrand->execute($brand_id);
    }


    public function update(UpdateBrandRequest $request, int $brand_id)
    {
        return $this->updateBrand->execute($request, $brand_id);
    }

    public function destroy(int $brand_id)
    {
      return $this->deleteBrand->execute($brand_id);
    }
}
