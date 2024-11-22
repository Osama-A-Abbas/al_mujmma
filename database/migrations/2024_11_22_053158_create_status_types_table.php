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
        Schema::create('status_types', function (Blueprint $table) {
            $table->id();
            //input as a string from the status_types seeder
            $table->string('status_type'); //payment_status, Order_status,  Delivery_status
            $table->text('status_type_description'); // description of the status_type
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_types');
    }
};
