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
                'name' => 'Credit Card',
                'description' => 'A traditional credit card payment method.',
                'type' => 'credit',
            ],
            [
                'name' => 'PayPal',
                'description' => 'A popular online payment system.',
                'type' => 'third-party',  
            ],
            [
                'name' => 'Wallet',
                'description' => 'Use your account balance to pay.',
                'type' => 'wallet',       
            ],
            [
                'name' => 'Bank Transfer',
                'description' => 'Transfer money directly from your bank.',
                'type' => 'credit',
            ],
        ]);
    }
}
