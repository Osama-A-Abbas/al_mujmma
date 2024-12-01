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
        Schema::create('collectors', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('user_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id'); // Adds an index manually for performance.

            $table->date('date_of_birth');
            $table->string('identification_number', 10)->unique();
            $table->text('identification_card_document')->nullable();

            $table->integer('completed_orders')->nullable()->default(0);
            $table->integer('canceled_orders')->nullable()->default(0);
            //FK: market_id ✔✔
            $table->boolean('is_ready_to_collect')->default('0'); // 1 = True => receive orders, 0 = False => does not receive orders
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collectors');
    }
};
