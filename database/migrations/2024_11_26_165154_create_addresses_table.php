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
            
            $table->unsignedBigInteger(column: 'user_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_id')->references( 'id')->on('users')->constrained('users')->onDelete('cascade');
            $table->index(columns: 'user_id'); // Adds an index manually for performance.

            $table->integer('unit_number');
            $table->integer('street_number');
            $table->text('address_line_1');
            $table->text('address_line_2')->nullable();
            $table->string('city');
            $table->string('region');
            $table->string('postal_code');
            $table->text('location_google_maps');
            $table->timestamps();

            // Ensure that each user can only have one address with the same location
        

        });
    }

    /**
     * Reverse the migrations.
     */
     public function down()
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    
        Schema::dropIfExists('addresses');
    }
};
