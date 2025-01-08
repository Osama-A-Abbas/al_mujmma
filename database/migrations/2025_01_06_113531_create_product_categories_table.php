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
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name')->unique(); // Universal category name
            $table->text('category_description')->nullable(); // Optional description
            $table->string('category_image')->nullable(); // Optional image

            $table->unsignedBigInteger('size_category_id')->index()->nullable();
            $table->foreign('size_category_id')->references('id')->on('size_categories')->onDelete('cascade');

            $table->unsignedBigInteger('parent_category_id')->index()->nullable(); // Allow top-level categories
            $table->foreign('parent_category_id')->references('id')->on('product_categories')->onDelete('cascade');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
