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
        Schema::table('collectors', function (Blueprint $table) {
            // The FK of the collector_market_details table
            $table->unsignedBigInteger('collector_market_detail_id')->nullable();
            $table->foreign('collector_market_detail_id')->references('id')->on('collector_market_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collectors', function (Blueprint $table) {
            // Drop the foreign key constraint and the column if the migration is rolled back
            $table->dropForeign(['collector_market_detail_id']);
            $table->dropColumn('collector_market_detail_id');
        });
    }
};
