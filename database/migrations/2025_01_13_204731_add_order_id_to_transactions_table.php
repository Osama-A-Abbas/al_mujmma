<!-- <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderIdToTransactionsTable extends Migration
{
    // /**
    //  * Run the migrations.
    //  *
    //  * @return void
    //  */
    // public function up()
    // {
    //     Schema::table('transactions', function (Blueprint $table) {
    //     $table->unsignedBigInteger('order_id')->nullable()->after('id'); // Add the column
    //     $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade'); // Add foreign key constraint
    //      });
    // }

    // /**
    //  * Reverse the migrations.
    //  *
    //  * @return void
    //  */
    // public function down()
    // {
    //     Schema::table('transactions', function (Blueprint $table) {
    //         $table->dropForeign(['order_id']); // Drop foreign key
    //         $table->dropColumn('order_id'); // Drop the column
    //      });
    // }
}
