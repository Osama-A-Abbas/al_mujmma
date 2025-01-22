<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('statuses')->insert([
            // user_account_status
            [
                'status_name' => 'active',
                'status_description' => 'The user account is active and usable.',
                'status_type_id' => 1, // user_account_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'inactive',
                'status_description' => 'The user account is inactive and cannot be used.',
                'status_type_id' => 1, // user_account_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'suspended',
                'status_description' => 'The user account is suspended due to violations or other reasons.',
                'status_type_id' => 1, // user_account_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'under_revision',
                'status_description' => 'The user account is under revision.',
                'status_type_id' => 1, // user_account_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // session_status
            [
                'status_name' => 'active',
                'status_description' => 'The session is currently active.',
                'status_type_id' => 2, // session_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'expired',
                'status_description' => 'The session has expired and is no longer valid.',
                'status_type_id' => 2, // session_status
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // shopping_cart_status
            [
                'status_name' => 'open',
                'status_description' => 'The shopping cart is open for adding items.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'closed',
                'status_description' => 'The shopping cart has been checked out.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'abandoned',
                'status_description' => 'The shopping cart has been abandoned by the user.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // shopping_cart_item_status
            [
                'status_name' => 'active',
                'status_description' => 'The shopping cart item is currently active and in use.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'removed',
                'status_description' => 'The shopping cart item has been removed.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'checked_out',
                'status_description' => 'The shopping cart item has been checked out.',
                'status_type_id' => 3, // shopping_cart_status
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // payment_status
            [
                'status_name' => 'pending',
                'status_description' => 'The payment is pending and has not been processed.',
                'status_type_id' => 4, // payment_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'completed',
                'status_description' => 'The payment has been successfully processed.',
                'status_type_id' => 4, // payment_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'failed',
                'status_description' => 'The payment attempt has failed.',
                'status_type_id' => 4, // payment_status
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // order_status
            [
                'status_name' => 'pending',
                'status_description' => 'The order is awaiting confirmation.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'processed',
                'status_description' => 'The order is being prepared.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'shipped',
                'status_description' => 'The order has been shipped.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'delivered',
                'status_description' => 'The order has been delivered to the customer.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'canceled',
                'status_description' => 'The order has been shipped.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'returned',
                'status_description' => 'The order has been delivered to the customer.',
                'status_type_id' => 5, // order_status // also order item
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'completed',
                'status_description' => 'Order has been successfully completed.',
                'status_type_id' => 8, // Order status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'failed',
                'status_description' => 'Order failed due to an error or cancellation.',
                'status_type_id' => 8, // Order status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'refunded',
                'status_description' => 'Order has been refunded to the user.',
                'status_type_id' => 8, // Order status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // delivery_status
            [
                'status_name' => 'in_transit',
                'status_description' => 'The delivery is currently in transit.',
                'status_type_id' => 6, // delivery_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'delivered',
                'status_description' => 'The package has been delivered successfully.',
                'status_type_id' => 6, // delivery_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'failed',
                'status_description' => 'The delivery attempt has failed.',
                'status_type_id' => 6, // delivery_status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'pending',
                'status_description' => 'Transaction is pending and awaiting approval.',
                'status_type_id' => 7, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'completed',
                'status_description' => 'Transaction has been successfully completed.',
                'status_type_id' => 7, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'failed',
                'status_description' => 'Transaction failed due to an error or cancellation.',
                'status_type_id' => 7, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'refunded',
                'status_description' => 'Transaction has been refunded to the user.',
                'status_type_id' => 7, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'canceled',
                'status_description' => 'Transaction has been canceled by the user or admin.',
                'status_type_id' => 7, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'accepted',
                'status_description' => 'Order Accepted by Collector.',
                'status_type_id' => 8, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'being_collected',
                'status_description' => 'The Order Is Being Collected.',
                'status_type_id' => 8, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'ready',
                'status_description' => 'The Order Is ready for pickup or delivery.',
                'status_type_id' => 8, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'completed',
                'status_description' => 'The order is completed and was picked up by delivery or the customer.',
                'status_type_id' => 8, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'failed',
                'status_description' => 'The Order Failed.',
                'status_type_id' => 8, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_name' => 'Order Ready For Pickup',
                'status_description' => 'The Order Failed.',
                'status_type_id' => 5, // Transaction status
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
