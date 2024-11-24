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
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            //input as a string from the status_seeder
            $table->string('status_name');//pending, accepted, rejected...Active, Inactive, Suspended...
            $table->text('status_description')->nullable(); // description of the status

            $table->unsignedBigInteger('status_type_id')->nullable(); // fk to status_types
            $table->foreign('status_type_id')->references('id')->on('status_types')->onDelete('cascade');
            $table->index('status_type_id'); // Adds an index manually for performance.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
