<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\GlobalCategory\IndexGlobalCategory;
use App\Services\ProductsSystem\GlobalCategory\ShowGlobalCategoryById;
use App\Services\ProductsSystem\GlobalCategory\CreateGlobalCategory;
use App\Services\ProductsSystem\GlobalCategory\DeleteGlobalCategory;

use App\Http\Requests\ProductsSystem\GlobalCategory\CreateGlobalCategoryRequest;
use App\Services\ProductsSystem\GlobalCategory\UpdateGlobalCategory;
use App\Http\Requests\ProductsSystem\GlobalCategory\UpdateGlobalCategoryRequest;

class GlobalCategoryController extends Controller
{

    protected $indexGlobalCategory;
    protected $showGlobalCategoryById;
    protected $createGlobalCategory;
    protected $deleteGlobalCategory;
    protected $updateGlobalCategory;
    public function __construct(IndexGlobalCategory $indexGlobalCategory, ShowGlobalCategoryById $showGlobalCategoryById,
    CreateGlobalCategory $createGlobalCategory, DeleteGlobalCategory $deleteGlobalCategory
    ,UpdateGlobalCategory $updateGlobalCategory)
    {
        $this->indexGlobalCategory = $indexGlobalCategory;
        $this->showGlobalCategoryById = $showGlobalCategoryById;
        $this->createGlobalCategory = $createGlobalCategory;
        $this->deleteGlobalCategory = $deleteGlobalCategory;
        $this->updateGlobalCategory = $updateGlobalCategory;
    }


    public function index()
    {
        return $this->indexGlobalCategory->execute();
    }

    public function store(CreateGlobalCategoryRequest $request)
    {
        return $this->createGlobalCategory->execute($request);
    }

    public function showById(int $id)
    {
        return $this->showGlobalCategoryById->execute($id);
    }

    public function update(UpdateGlobalCategoryRequest $request,int $id)
    {
        return $this->updateGlobalCategory->execute($request, $id);
    }

    public function destroy(int $id)
    {
        return $this->deleteGlobalCategory->execute($id);
    }
}
