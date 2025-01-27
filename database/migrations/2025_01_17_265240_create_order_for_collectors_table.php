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
            Schema::create('order_for_collectors', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('order_id')->index()->nullable();
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

                $table->unsignedBigInteger('collector_id')->index()->nullable();
                $table->foreign('collector_id')->references('id')->on('collectors')->onDelete('cascade');

                $table->unsignedBigInteger('status_id')->index()->nullable();
                $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

                $table->boolean('auto_replacement')->default(true);

                //
                $table->boolean('is_collected')->default(false);

                $table->timestamps();
               // $table->softDeletes();

            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('order_for_collectors');
        }
    };
