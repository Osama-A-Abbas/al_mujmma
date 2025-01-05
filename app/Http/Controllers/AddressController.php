<?php

namespace App\Http\Controllers;

use App\Http\Requests\Address\AddressRequest;
use App\Services\Address\IndexAddress;
use App\Services\Address\CreateAddress;
use App\Services\Address\ShowAuthAddress;
use App\Services\Address\ShowAddressById;
use App\Services\Address\DeleteAddress;
use App\Services\Address\UpdateAddress;
use App\Models\User;
class AddressController extends Controller
{
    protected $indexAddress;
    protected $createAddress;
    protected $showAuthAddress;
    protected $showAddressById;
    protected $deleteAddress;
    protected $updateAddress;

    public function __construct(
        IndexAddress $indexAddress,
        CreateAddress $createAddress,
        ShowAuthAddress $showAuthAddress,
        ShowAddressById $showAddressById,
        DeleteAddress $deleteAddress,
        UpdateAddress $updateAddress
    ) {
        $this->indexAddress = $indexAddress;
        $this->createAddress = $createAddress;
        $this->showAuthAddress = $showAuthAddress;
        $this->showAddressById = $showAddressById;
        $this->deleteAddress = $deleteAddress;
        $this->updateAddress = $updateAddress;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->indexAddress->getAllAddresses();
    }

     /**
     * Create for authenticated user an address.
     */
    public function store(AddressRequest $request)
    {
        return $this->createAddress->createAddress($request);
    }

    /**
     * Display the authenticated user's addresses.
     */
    public function showAuth()
    {
        return $this->showAuthAddress->showAddress();
    }

    /**
     * Display the specified address by ID.
     */
    public function showById(int $id)
    {
        return $this->showAddressById->showAddressById($id);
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
    public function destroy(int $id)
    {
        return $this->deleteAddress->deleteAddress($id);
    }
}
