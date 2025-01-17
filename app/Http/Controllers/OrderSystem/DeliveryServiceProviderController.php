<?php

namespace App\Http\Controllers\OrderSystem;

use App\Http\Controllers\Controller;

use App\Models\OrderSystem\DeliveryServiceProvider;
use Illuminate\Http\Request;

class DeliveryServiceProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(DeliveryServiceProvider::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DeliveryServiceProvider $deliveryServiceProvider)
    {
        return response()->json($deliveryServiceProvider);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryServiceProvider $deliveryServiceProvider)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeliveryServiceProvider $deliveryServiceProvider)
    {
        //
    }
}
