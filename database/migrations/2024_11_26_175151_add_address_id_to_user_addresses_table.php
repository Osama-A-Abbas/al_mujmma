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
        Schema::table('user_addresses', function (Blueprint $table) {
            // Add address_id column for storing the address reference
            $table->unsignedBigInteger('address_id')->nullable(); 

            // Set foreign key reference to addresses table
            $table->foreign('address_id')->references('id')->on('addresses')->onDelete('cascade');
            
            // Add index on address_id for performance
            $table->index('address_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            // Drop foreign key constraint and the address_id column
            $table->dropForeign(['address_id']);
            $table->dropColumn('address_id');
        });
    }
};
