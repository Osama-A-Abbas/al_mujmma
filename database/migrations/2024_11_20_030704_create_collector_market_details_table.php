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
        //These info belongs to a specific Collector about the market they work for
        //The PK of this table will be given to the collectors_table as a FK
        Schema::create('collector_market_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('collector_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('collector_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('market_name')->nullable();
            $table->string('market_branch_name')->nullable();
            $table->text('market_address')->nullable();
            $table->text('proving_document')->nullable(); // a document that proves that the Collector works for this market
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collector_market_details');
    }
};
