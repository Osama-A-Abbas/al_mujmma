<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodsSeeder extends Seeder  
{
    public function run()
    {
        DB::table('payment_methods')->insert([
            [
                'method_name' => 'credit_card', // Payment method  
                'description' => 'Payments made using a credit card.',
            ],
            [
                'method_name' => 'paypal', // Payment method  
                'description' => 'Payments made using PayPal.',
            ],
            [
                'method_name' => 'bank_transfer', // Payment method  
                'description' => 'Payments made through bank transfers.',
            ],
            [
                'method_name' => 'cash', // Payment method  
                'description' => 'Payments made in cash.',
            ],
        ]);
    }
}