<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaymentFieldsToPendingOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('pending_orders', function (Blueprint $table) {
            $table->string('payment_method', 40)->nullable()->after('total_paid');
            $table->string('payment_account', 120)->nullable()->after('payment_method');
        });
    }

    public function down()
    {
        Schema::table('pending_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_account']);
        });
    }
}
