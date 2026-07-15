<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCostPriceToProductKeluarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_keluar', function (Blueprint $table) {
            $table->decimal('cost_price', 15, 2)
                  ->nullable()
                  ->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_keluar', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
}