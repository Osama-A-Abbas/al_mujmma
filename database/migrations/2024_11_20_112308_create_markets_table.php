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
        Schema::create('markets', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable(); // the id of the type - to know what is the user -
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id'); // Adds an index manually for performance.

            $table->string('market_name');
            $table->string('market_branch');
            $table->text('market_logo')->nullable();//file
            $table->string('commercial_register_number', 10)->unique();
            $table->text('commercial_register_document')->nullable();//file
            $table->unsignedInteger ('number_of_collectors')->nullable()->default(0); // unsignedInteger = store only POSTIVE integers
            $table->boolean('is_ready_to_receive_orders')->default('1'); // 1 = True => The market store is launched and ready to receive orders from , 0 = False=> The market store is hidden and does not receive orders

            $table->boolean('has_active_collectors')->default('1')->nullable()->index(); // 1 = True => The market has available collectors , 0 = False=> The market does not have available collectors
            //  !!! نحتاج نضيف متغير يحدد وضع الماركت في التعامل مع الطلبات - هل هو قادر على التجميع ام لا!!!! ✔✔👆👆
            //$table->boolean('number_of_active_collectors')->default('1')->nullable()->index(); // 1 = True => The market has available collectors , 0 = False=> The market does not have available collectors


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
