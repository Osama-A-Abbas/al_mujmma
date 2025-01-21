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
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            $table->unsignedBigInteger('market_id')->index()->nullable();
            $table->foreign('market_id')->references('id')->on('markets')->onDelete('set null');

            $table->unsignedBigInteger('status_id')->index()->nullable(); //order status 16,17,18,19
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('set null');

            $table->unsignedBigInteger('address_id')->index()->nullable();
            $table->foreign('address_id')->references('id')->on('addresses')->onDelete('set null');

            $table->unsignedBigInteger('transaction_id')->index()->nullable();
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');

            $table->unsignedBigInteger('payment_method_id')->index()->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('set null');


            $table->unsignedBigInteger('shopping_cart_id')->index()->nullable();
            $table->foreign('shopping_cart_id')->references('id')->on('shopping_carts')->onDelete('set null');

            $table->timestamp('arrival_date')->nullable();

            $table->decimal('total_amount', 10, 2)->nullable();
            $table->enum('receiving_method', ['self_pickup', 'delivery'])->comment('self_pickup or delivery')->nullable();

            //Indicates whether the market had a collector when the order was placed (true or false).
           $table->boolean('is_collector_available')->default(true); // check if market has collector during order setup process, if (market->has_active_collectors == false).....

            $table->integer('retrieval_otp')->nullable();
            $table->timestamp('retrieval_otp_expires_at')->nullable();

            $table->timestamps();
           // $table->softDeletes();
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
