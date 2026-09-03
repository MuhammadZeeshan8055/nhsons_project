<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAccountLedgersTable extends Migration
{
    public function up()
    {
        Schema::create('account_ledgers', function (Blueprint $table) {
            $table->increments('id');
            // null = Cash account
            $table->unsignedInteger('payment_id')->nullable()->index();
            $table->string('type', 20); // opening | in | out
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->string('to_whom', 150)->nullable();
            $table->string('description', 255)->nullable();
            $table->string('reference', 80)->nullable();
            $table->string('source', 40)->nullable(); // manual | pending_order | ledger
            $table->unsignedInteger('source_id')->nullable();
            $table->date('transaction_date');
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['payment_id', 'transaction_date']);
            $table->index(['source', 'source_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_ledgers');
    }
}
