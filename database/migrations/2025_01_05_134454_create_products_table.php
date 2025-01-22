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
        //belongs to no market, only market and admin can create them
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('product_name')->unique();

            $table->text('product_description')->nullable();
            $table->text('care_instructions')->nullable();
            $table->text('about')->nullable();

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
