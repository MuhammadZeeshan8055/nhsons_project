<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendingOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::create('pending_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pending_order_id');
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('product_id');
            $table->integer('qty');
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('pending_order_id')->references('id')->on('pending_orders')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_order_items');
    }
}
