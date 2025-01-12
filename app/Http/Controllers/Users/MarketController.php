<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Market\FilterMarketsRequest;
use App\Http\Requests\Market\MarketUpdateRequest;
use Illuminate\Http\Request;

use App\Services\Market\IndexMarket;
use App\Services\Market\ShowAuthMarket;
use App\Services\Market\ShowMarketById;
use App\Services\Market\UpdateMarket;
use App\Services\Market\DeleteMarket;

use Illuminate\Database\Query\IndexHint;

class MarketController extends Controller
{

    protected $indexMarket;
    protected $showAuthMarket;
    protected $showMarketById;
    protected $deleteMarket;
    protected $updateMarket;
    public function __construct(IndexMarket $indexMarket, ShowAuthMarket $showAuthMarket,
     ShowMarketById $showMarketById, DeleteMarket $deleteMarket, UpdateMarket $updateMarket)
    {
        $this->indexMarket = $indexMarket;
        $this->showAuthMarket = $showAuthMarket;
        $this->showMarketById = $showMarketById;
        $this->deleteMarket = $deleteMarket;
        $this->updateMarket= $updateMarket;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(FilterMarketsRequest $request)
    {
        try {
            // Get per_page separately, with a default of 20
            $perPage = $request->input('per_page', 20);

            // Exclude per_page from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexMarket->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return $this->showMarketById->execute($id);
    }


    public function showById(int $id)
    {
        return $this->showMarketById->execute($id);
    }

    public function showMarketsPublicInfo()
    {
        return $this->showMarketById->showMarketsPublicInfo();
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(MarketUpdateRequest $request)
    {
        return $this->updateMarket->execute($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        return $this->deleteMarket->execute($id);
    }
}
