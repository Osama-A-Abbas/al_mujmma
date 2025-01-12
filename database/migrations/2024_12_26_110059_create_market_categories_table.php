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
        // Schema::create('market_categories', function (Blueprint $table) {
        //     $table->id();

        //     $table->string('name')->nullable(); // Optional market-specific name
        //     $table->text('description')->nullable(); // Optional market-specific description
        //     $table->string('image')->nullable(); // Optional market-specific image
        //     $table->boolean('is_active')->default(true); // Whether this category is active for the market

        //     $table->unsignedBigInteger('market_id');
        //     $table->foreign('market_id')->references('id')->on('markets')->onDelete('cascade');

        //     $table->unsignedBigInteger('global_category_id'); // Links to global category
        //     $table->foreign('global_category_id')->references('id')->on('global_categories')->onDelete('cascade');

        //     $table->timestamps();

        // });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_categories');
    }
};
