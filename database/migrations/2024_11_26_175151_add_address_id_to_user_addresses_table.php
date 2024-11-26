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
            $table->unsignedBigInteger(column: 'address_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('address_id')->references(columns: 'id')->on('user_addresses')->constrained('user_addresses')->onDelete('cascade');
            $table->index(columns: 'address_id'); // Adds an index manually for performance.
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropForeign(['address_id']);
            $table->dropColumn('address_id');
        });
    }
};
