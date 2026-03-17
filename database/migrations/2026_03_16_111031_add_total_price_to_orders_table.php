<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalPriceToOrdersTable extends Migration
{
    public function up()
    {
        // Only add if the column does not exist
        if (!Schema::hasColumn('orders', 'total_price')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('total_price', 10, 2)->after('quantity');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('orders', 'total_price')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('total_price');
            });
        }
    }
}