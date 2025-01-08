<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressesTable extends Migration
{
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('country', 100);
            $table->string('region', 100);
            $table->string('city', 100);
            $table->string('street_name', 255);
            $table->string('unit_number', 50)->nullable();
            $table->text('address_line_1');
            $table->text('address_line_2')->nullable();
            $table->text('location_google_maps')->nullable();
            $table->string('postal_code', 20);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('addresses');
    }
}
