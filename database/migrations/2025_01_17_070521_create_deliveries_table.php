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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('order_id')->index()->nullable();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            $table->unsignedBigInteger('status_id')->index()->nullable(); // delivery_status_id
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

            $table->timestamp('delivery_date')->nullable();

            $table->decimal('delivery_fee', 8, 2)->nullable()->default(12);

            $table->unsignedBigInteger('delivery_service_provider_id')->index()->nullable();
            $table->foreign('delivery_service_provider_id')->references('id')->on('delivery_service_providers')->onDelete('cascade');

            //if he should just pick up and delivers, or should collects too
            $table->boolean('delivery_requires_collection')->nullable()->default(false);


            $table->timestamps();
           // $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
