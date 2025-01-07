<?php

namespace App\Http\Controllers\ProductsSystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\SizeOption\CreateSizeOption;
use App\Services\ProductsSystem\SizeOption\DeleteSizeOption;
use App\Services\ProductsSystem\SizeOption\IndexSizeOption;
use App\Services\ProductsSystem\SizeOption\ShowSizeOption;
use App\Services\ProductsSystem\SizeOption\UpdateSizeOption;

use App\Http\Requests\ProductsSystem\SizeOption\CreateSizeOptionRequest;
use App\Http\Requests\ProductsSystem\SizeOption\UpdateSizeOptionRequest;
use App\Http\Requests\ProductsSystem\SizeOption\FilterSizeOptionRequest;

class SizeOptionController extends Controller
{
    protected $indexSizeOption;
    protected $showSizeOption;
    protected $createSizeOption;
    protected $deleteSizeOption;
    protected $updateSizeOption;

    public function __construct(IndexSizeOption $indexSizeOption, ShowSizeOption $showSizeOption,
    CreateSizeOption $createSizeOption, DeleteSizeOption $deleteSizeOption, UpdateSizeOption $updateSizeOption)
    {
        $this->indexSizeOption = $indexSizeOption;
        $this->showSizeOption = $showSizeOption;
        $this->createSizeOption = $createSizeOption;
        $this->deleteSizeOption = $deleteSizeOption;
        $this->updateSizeOption = $updateSizeOption;
    }

    public function index(FilterSizeOptionRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();
            $response = $this->indexSizeOption->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateSizeOptionRequest $request)
    {
        return $this->createSizeOption->execute($request);
    }

    public function show(int $size_option_id)
    {
        return $this->showSizeOption->execute($size_option_id);
    }

    public function update(UpdateSizeOptionRequest $request, int $size_option_id)
    {
        return $this->updateSizeOption->execute($request, $size_option_id);
    }

    public function destroy(int $size_option_id)
    {
        return $this->deleteSizeOption->execute($size_option_id);
    }
}
