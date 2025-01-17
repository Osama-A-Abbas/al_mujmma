<?php

namespace App\Services\OrderSystem;

use App\Models\OrderSystem\Delivery;
use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateDelivery
{
    public function execute($request)
    {
        try {
            DB::beginTransaction();

            $delivery = new Delivery();


            // Save the model first to get the ID


            DB::commit();

        } catch (\Exception $e) {
            
        }
    }
}
