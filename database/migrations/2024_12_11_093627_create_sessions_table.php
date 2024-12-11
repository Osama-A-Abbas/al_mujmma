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
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary()->unique();

            $table->unsignedBigInteger('user_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id'); // Adds an index manually for performance.

            $table->unsignedBigInteger('user_type_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_type_id')->references('id')->on('user_types');
            $table->index('user_type_id'); // Adds an index manually for performance.

            $table->enum('status', ['active', 'expired', 'abandoned'])->default('active');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');

            //$table->timestamp('expires_at')->nullable();
            $table->integer('last_activity')->index();

            // Uncomment if needed later:
            // $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
