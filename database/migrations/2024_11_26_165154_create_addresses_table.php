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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->integer('unit_number');
            $table->integer( 'street_number');
            $table->text( 'address_line_1');
            $table->text( 'address_line_2')->nullable();
            $table->string('city');
            $table->string('region');
            $table->string('postal_code');
            $table->text( 'location_google_maps');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
