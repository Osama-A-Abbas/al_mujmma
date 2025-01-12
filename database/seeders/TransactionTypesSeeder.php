<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionTypesSeeder extends Seeder
{
    public function run()
    {
        DB::table('transaction_types')->insert([
            [
                'transaction_type' => 'wallet', // Transaction type
                'description' => 'Transaction related to wallet actions (deposit, withdrawal).',
            ],
            [
                'transaction_type' => 'order', // Transaction type
                'description' => 'Transaction related to the purchase of products or services.',
            ],
            [
                'transaction_type' => 'refund', // Transaction type
                'description' => 'Transaction related to the refund process for orders.',
            ],
        ]);
    }
}

