<?php

namespace App\Http\Controllers;

use App\Http\Requests\Address\AddressRequest;
use App\Http\Requests\Address\FilterAddressRequest;
use App\Services\Address\IndexAddress;
use App\Services\Address\CreateAddress;
use App\Services\Address\ShowAuthAddress;
use App\Services\Address\ShowAddress;
use App\Services\Address\DeleteAddress;
use App\Services\Address\UpdateAddress;
use App\Models\User;
class AddressController extends Controller
{
    protected $indexAddress;
    protected $createAddress;
    protected $showAuthAddress;
    protected $showAddress;
    protected $deleteAddress;
    protected $updateAddress;

    public function __construct(
        IndexAddress $indexAddress,
        CreateAddress $createAddress,
        ShowAuthAddress $showAuthAddress,
        ShowAddress $showAddress,
        DeleteAddress $deleteAddress,
        UpdateAddress $updateAddress
    ) {
        $this->indexAddress = $indexAddress;
        $this->createAddress = $createAddress;
        $this->showAuthAddress = $showAuthAddress;
        $this->showAddress = $showAddress;
        $this->deleteAddress = $deleteAddress;
        $this->updateAddress = $updateAddress;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(FilterAddressRequest $request) 
    {
        try {
            // Get per_page value, with a default of 20
            $perPage = $request->input('per_page', 20);
    
            // Exclude 'per_page' from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();
    
            // Call the service method to get filtered and paginated addresses
            $response = $this->indexAddress->getAllAddresses($filters, $perPage);
    
            // Return the response in JSON format
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            // Handle database-related exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            // Handle other unexpected exceptions
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
    
     /**
     * Create for authenticated user an address.
     */
    public function store(AddressRequest $request)
    {
        return $this->createAddress->createAddress($request);
    }

    /**
     * Display the specified address by ID.
     */
    public function showAddress(int $address_id)
    {
        return $this->showAddress->showAddress($address_id);
    }

    /**
     * Update the specified address in storage.
     */
    public function update(AddressRequest $request, $addressId)
    {
        return $this->updateAddress->updateAddress($request, $addressId);
    }
    
    /**
     * Remove the specified address from storage.
     */
    public function destroy(int $address_id)
    {
        return $this->deleteAddress->deleteAddress($address_id);
    }
}
