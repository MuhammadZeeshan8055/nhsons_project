<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RecreateLedgerPaymentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('ledger_payments')) {
            return;
        }

        Schema::create('ledger_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ledger_id');
            $table->string('payment_method', 40);
            $table->unsignedInteger('payment_account')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('ledger_id')
                ->references('id')
                ->on('ledgers')
                ->onDelete('cascade');

            $table->index('ledger_id');
            $table->index(['payment_method', 'payment_account']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ledger_payments');
    }
}
