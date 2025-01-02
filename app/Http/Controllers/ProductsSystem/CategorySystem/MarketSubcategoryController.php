<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\CreateMarketSubcategory;
use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\IndexMarketSubcategory;
use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\ShowMarketSubcategory;
use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\UpdateMarketSubcategory;
use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\DeleteMarketSubcategory;


use App\Http\Requests\ProductsSystem\MarketSubcategory\CreateMarketSubcategoryRequest;
use App\Http\Requests\ProductsSystem\MarketSubcategory\UpdateMarketSubcategoryRequest;
use Illuminate\Http\Request;

class MarketSubcategoryController extends Controller
{
    protected $createMarketSubcategory;
    protected $indexMarketSubcategory;
    protected $showMarketSubcategory;
    protected $updateMarketSubcategory;
    protected $deleteMarketSubcategory;

    public function __construct(
        CreateMarketSubcategory $createMarketSubcategory,
        IndexMarketSubcategory $indexMarketSubcategory,
        ShowMarketSubcategory $showMarketSubcategory,
        UpdateMarketSubcategory $updateMarketSubcategory,
        DeleteMarketSubcategory $deleteMarketSubcategory
    )
    {
        $this->createMarketSubcategory = $createMarketSubcategory;
        $this->indexMarketSubcategory = $indexMarketSubcategory;
        $this->showMarketSubcategory = $showMarketSubcategory;
        $this->updateMarketSubcategory = $updateMarketSubcategory;
        $this->deleteMarketSubcategory = $deleteMarketSubcategory;

    }
    public function index()
    {
        return $this->indexMarketSubcategory->execute();
    }

    public function store(CreateMarketSubcategoryRequest $request)
    {
        return $this->createMarketSubcategory->execute($request);
    }

    public function showBySubcategoryId($subcategory_id)
    {     //show a market subcategory by the subcategory_id
        return $this->showMarketSubcategory->showBySubcategoryId($subcategory_id);
    }

    public function showByMarketId(int $market_id)
    {     // show all subcategories of a market by the market_id
        return $this->showMarketSubcategory->showSubcategoriesByMarketId($market_id);
    }

    public function showByMarketCategoryId(int $market_category_id)
    {     // show all subcategories of a market_category by the market_category_id
        return $this->showMarketSubcategory->showSubcategoriesByMarketCategoryId($market_category_id);
    }

    public function filter(Request $request){
        return $this->showMarketSubcategory->filter($request);
    }


    public function update(UpdateMarketSubcategoryRequest $request, int $subcategory_id)
    {
        return $this->updateMarketSubcategory->execute($request, $subcategory_id);
    }

    public function destroy(int $category_id)
    {
        return $this->deleteMarketSubcategory->execute($category_id);
    }
}
