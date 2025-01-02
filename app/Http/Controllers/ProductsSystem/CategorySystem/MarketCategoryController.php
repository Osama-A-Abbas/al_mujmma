<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;

use App\Services\ProductsSystem\CategorySystem\MarketCategory\CreateMarketCategory;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\IndexMarketCategory;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\ShowMarketCategoryById;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\ShowOneMarketCategories;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\ShowAuthMarketCategories;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\DeleteMarketCategory;
use App\Services\ProductsSystem\CategorySystem\MarketCategory\UpdateMarketCategory;

use App\Http\Requests\ProductsSystem\MarketCategory\CreateMarketCategoryRequest;
use App\Http\Requests\ProductsSystem\MarketCategory\UpdateMarketCategoryRequest;


class MarketCategoryController extends Controller
{

    protected $createMarketCategory;
    protected $indexMarketCategory;
    protected $showMarketCategoryById;
    protected $showOneMarketCategories;
    protected $updateMarketCategory;
    protected $deleteMarketCategory;
    protected $showAuthMarketCategories;
    public function __construct(
        CreateMarketCategory $createMarketCategory,
        IndexMarketCategory $indexMarketCategory,
        ShowMarketCategoryById $showMarketCategoryById,
        ShowOneMarketCategories $showOneMarketCategories,
        UpdateMarketCategory $updateMarketCategory,
        DeleteMarketCategory $deleteMarketCategory,
        ShowAuthMarketCategories $showAuthMarketCategories
    ) {

        $this->createMarketCategory = $createMarketCategory;
        $this->indexMarketCategory = $indexMarketCategory;
        $this->showMarketCategoryById = $showMarketCategoryById;;
        $this->showOneMarketCategories = $showOneMarketCategories;
        $this->updateMarketCategory = $updateMarketCategory;
        $this->deleteMarketCategory = $deleteMarketCategory;
        $this->showAuthMarketCategories = $showAuthMarketCategories;

    }


    public function index()
    {
        return $this->indexMarketCategory->execute();
    }

    public function store(CreateMarketCategoryRequest $request)
    {
        return $this->createMarketCategory->execute($request);
    }

    public function showById(int $id)
    {    // show one category given the category_id
        return $this->showMarketCategoryById->execute($id);
    }

    public function showByMarketId(int $market_id)
    {   // show one market categories given the market_id
        return $this->showOneMarketCategories->execute($market_id);
    }

    public function showAuthMarketCategories()
    {   // show the categories of the authetnacted (logged in with token ) market
        return $this->showAuthMarketCategories->execute();
    }

    public function update(UpdateMarketCategoryRequest $request,int $category_id)
    {
        return $this->updateMarketCategory->execute($request, $category_id);
    }

    public function destroy(int $category_id)
    {
        return $this->deleteMarketCategory->execute($category_id);
    }
}
