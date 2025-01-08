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
        Schema::create('product_size_variations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_item_id')->index()->nullable();
            $table->foreign('product_item_id')->references('id')->on('product_items')->onDelete('cascade');

            $table->unsignedBigInteger('size_option_id')->index()->nullable();
            $table->foreign('size_option_id')->references('id')->on('size_options')->onDelete('cascade');

            $table->integer('quantity')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
