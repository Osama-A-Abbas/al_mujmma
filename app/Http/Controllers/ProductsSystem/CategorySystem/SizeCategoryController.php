<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\CategorySystem\SizeCategory\CreateSizeCategory;
use App\Services\ProductsSystem\CategorySystem\SizeCategory\DeleteSizeCategory;
use App\Services\ProductsSystem\CategorySystem\SizeCategory\IndexSizeCategory;
use App\Services\ProductsSystem\CategorySystem\SizeCategory\ShowSizeCategory;
use App\Services\ProductsSystem\CategorySystem\SizeCategory\UpdateSizeCategory;


use App\Http\Requests\ProductsSystem\CategorySystem\SizeCategory\CreateSizeCategoryRequest;
use App\Http\Requests\ProductsSystem\CategorySystem\SizeCategory\UpdateSizeCategoryRequest;
use App\Http\Requests\ProductsSystem\CategorySystem\SizeCategory\FilterSizeCategoryRequest;

class SizeCategoryController extends Controller
{
    protected $indexSizeCategory;
    protected $showSizeCategory;
    protected $createSizeCategory;
    protected $deleteSizeCategory;
    protected $updateSizeCategory;

    public function __construct(IndexSizeCategory $indexSizeCategory, ShowSizeCategory $showSizeCategory,
    CreateSizeCategory $createSizeCategory, DeleteSizeCategory $deleteSizeCategory, UpdateSizeCategory $updateSizeCategory)
    {
        $this->indexSizeCategory = $indexSizeCategory;
        $this->showSizeCategory = $showSizeCategory;
        $this->createSizeCategory = $createSizeCategory;
        $this->deleteSizeCategory = $deleteSizeCategory;
        $this->updateSizeCategory = $updateSizeCategory;
    }

    public function index(FilterSizeCategoryRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();
            $response = $this->indexSizeCategory->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateSizeCategoryRequest $request)
    {
        return $this->createSizeCategory->execute($request);
    }

    public function show(int $size_category_id)
    {
        return $this->showSizeCategory->execute($size_category_id);
    }

    public function update(UpdateSizeCategoryRequest $request, int $size_category_id)
    {
        return $this->updateSizeCategory->execute($request, $size_category_id);
    }

    public function destroy(int $size_category_id)
    {
        return $this->deleteSizeCategory->execute($size_category_id);
    }
}
