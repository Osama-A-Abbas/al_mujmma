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
        Schema::create('shopping_cart_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shopping_cart_id')->index()->nullable();
            $table->foreign('shopping_cart_id')->references('id')->on('shopping_carts')->onDelete('cascade');

            $table->unsignedBigInteger('product_item_id')->index()->nullable();
            $table->foreign('product_item_id')->references('id')->on('product_items')->onDelete('cascade');

            $table->unsignedBigInteger('status_id')->index()->nullable(); //cart_item_status_id: ("active", "removed", "checked out")
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

            $table->integer('quantity')->nullable(); // quantity of the product item added to the cart

            $table->decimal('cart_item_price', 10, 2)->nullable();

            $table->timestamps();
           // $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopping_cart_items');
    }
};
