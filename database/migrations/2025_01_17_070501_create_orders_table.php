<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->index()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('market_id')->index()->nullable();
            $table->foreign('market_id')->references('id')->on('markets')->onDelete('cascade');

            $table->unsignedBigInteger('status_id')->index()->nullable(); //order status 16,17,18,19
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

            $table->unsignedBigInteger('address_id')->index()->nullable();
            $table->foreign('address_id')->references('id')->on('addresses')->onDelete('set null');

            $table->unsignedBigInteger('transaction_id')->index()->nullable();
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');

            $table->unsignedBigInteger('payment_method_id')->index()->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('cascade');


            $table->unsignedBigInteger('shopping_cart_id')->index()->nullable();
            $table->foreign('shopping_cart_id')->references('id')->on('shopping_carts')->onDelete('cascade');

            $table->timestamp('arrival_date')->nullable();

            $table->decimal('total_amount', 10, 2)->nullable();
            $table->enum('receiving_method', ['self_pickup', 'delivery'])->comment('self_pickup or delivery')->nullable();

            //Indicates whether the market had a collector when the order was placed (true or false).
           //$table->boolean('market_has_collector')->default(true); // check if market has collector during order setup process, if (market->has_active_collectors == false).....
           $table->boolean('is_collector_available')->default(true); // check if market has collector during order setup process, if (market->has_active_collectors == false).....

            //yes if self_pickup needs a collector; warn users if unavailable.
            //$table->boolean('self_pickup_requires_collector')->default(true);  // set up during order setup process,

            //yes if the delivery service needs to collect items; inform the delivery API.
            //$table->boolean('delivery_requires_collection')->default(true);

            $table->integer('retrieval_otp')->nullable();
            $table->timestamp('retrieval_otp_expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
