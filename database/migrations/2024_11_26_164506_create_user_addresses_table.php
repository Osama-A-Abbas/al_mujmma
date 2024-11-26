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
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger(column: 'user_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_id')->references(columns: 'id')->on('users')->constrained('users')->onDelete('cascade');
            $table->index(columns: 'user_id'); // Adds an index manually for performance.

            $table->boolean('is_defualt');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['user_id']);  // Drop the foreign key constraint on 'user_id'
            $table->dropForeign(['address_id']);  // Drop the foreign key constraint on 'address_id'
        });

        Schema::dropIfExists('user_addresses');
    }

};
