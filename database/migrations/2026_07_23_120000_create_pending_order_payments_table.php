<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePendingOrderPaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('pending_order_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pending_order_id');
            $table->string('payment_method', 40);
            $table->unsignedInteger('payment_account')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('pending_order_id')
                ->references('id')
                ->on('pending_orders')
                ->onDelete('cascade');

            $table->index('pending_order_id');
            $table->index(['payment_method', 'payment_account']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_order_payments');
    }
}
