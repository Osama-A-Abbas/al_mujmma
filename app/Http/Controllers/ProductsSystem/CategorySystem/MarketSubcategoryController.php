<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class MarketSubcategoryController extends Controller
{
    public function index()
    {
       // return $this->indexMarketCategory->execute();
    }

    public function store(CreateMarketCategoryRequest $request)
    {
        //return $this->createMarketCategory->execute($request);
    }

    public function showById(int $id)
    {    // show one category given the category_id
        //return $this->showMarketCategoryById->execute($id);
    }

    public function showByMarketId(int $market_id)
    {   // show one market categories given the market_id
        //return $this->showOneMarketCategories->execute($market_id);
    }

    public function update(UpdateMarketCategoryRequest $request,int $category_id)
    {
        //return $this->updateMarketCategory->execute($request, $category_id);
    }

    public function destroy(int $category_id)
    {
        //return $this->deleteMarketCategory->execute($category_id);
    }
}
