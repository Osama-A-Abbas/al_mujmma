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
        // Schema::create('market_subcategories', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name')->unique(); // Subcategory name
        //     $table->text('description')->nullable(); // Optional description
        //     $table->string('image')->nullable(); // Optional market-specific image
        //     $table->boolean('is_active')->default(true); // Whether this category is active for the market
        //     $table->timestamps();

        //     $table->unsignedBigInteger('market_category_id'); // Links to market-specific category
        //     $table->foreign('market_category_id')->references('id')->on('market_categories')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_subcategories');
    }
};
