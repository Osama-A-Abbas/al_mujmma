<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;

use App\Services\ProductsSystem\CategorySystem\MarketCategory\CreateMarketCategory;


use App\Http\Requests\ProductsSystem\MarketCategory\CreateMarketCategoryRequest;

class MarketCategoryController extends Controller
{

    protected $createMarketCategory;



    public function __construct(CreateMarketCategory $createMarketCategory,
    )
    {

        $this->createMarketCategory = $createMarketCategory;
     ;
    }


    public function index()
    {
        //return $this->indexGlobalCategory->execute();
    }

    public function store(CreateMarketCategoryRequest $request)
    {
        return $this->createMarketCategory->execute($request);
    }

    public function showById(int $id)
    {
       // return $this->showGlobalCategoryById->execute($id);
    }

    // public function update(UpdateGlobalCategoryRequest $request,int $id)
    // {
    //     return $this->updateGlobalCategory->execute($request, $id);
    // }

    public function destroy(int $id)
    {
       // return $this->deleteGlobalCategory->execute($id);
    }
}
