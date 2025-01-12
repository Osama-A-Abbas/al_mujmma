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
    {//store the product_items images here, each product_item may have many images related to it
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            //each product may have many images
            $table->unsignedBigInteger('product_item_id')->index()->nullable();
            $table->foreign('product_item_id')->references('id')->on('product_items')->onDelete('cascade');

            $table->string('product_item_image')->nullable(); // path of the image
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
