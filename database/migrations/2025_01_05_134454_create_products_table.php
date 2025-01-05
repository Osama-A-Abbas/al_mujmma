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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('product_name');
            $table->text('product_description')->nullable();
            $table->text('care_instructions')->nullable();
            $table->text('about')->nullable();


            $table->unsignedBigInteger('market_category_id')->index()->nullable(); // Links to market_categories
            $table->foreign('market_category_id')->references('id')->on('market_categories')->onDelete('cascade');

            $table->unsignedBigInteger('market_subcategory_id')->index()->nullable(); // Links to market_subcategories
            $table->foreign('market_subcategory_id')->references('id')->on('market_subcategories')->onDelete('cascade');


            $table->unsignedBigInteger('brand_id')->index()->nullable(); // Links to brands table
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
