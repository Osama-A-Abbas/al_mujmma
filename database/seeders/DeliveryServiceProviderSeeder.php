<?php

namespace Database\Seeders;

use App\Models\OrderSystem\DeliveryServiceProvider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeliveryServiceProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            ['delivery_provider_name' => 'Aramex', 'api_auth_token' => 'aramex_token_123', 'api_url' => 'https://api.aramex.com'],
            ['delivery_provider_name' => 'SMSA', 'api_auth_token' => 'smsa_token_123', 'api_url' => 'https://api.smsaexpress.com'],
            ['delivery_provider_name' => 'FedEx', 'api_auth_token' => 'fedex_token_123', 'api_url' => 'https://api.fedex.com'],
            ['delivery_provider_name' => 'DHL', 'api_auth_token' => 'dhl_token_123', 'api_url' => 'https://api.dhl.com'],
            ['delivery_provider_name' => 'Zajil Express', 'api_auth_token' => 'zajil_token_123', 'api_url' => 'https://api.zajil.com'],
        ];

        foreach ($providers as $provider) {
            DeliveryServiceProvider::create($provider);
        }
    }
}
