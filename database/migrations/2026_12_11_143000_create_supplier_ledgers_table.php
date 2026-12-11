<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierLedgersTable extends Migration
{
    public function up()
    {
        Schema::create('supplier_ledgers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('supplier_id');
            $table->string('bill_number', 50)->nullable();
            $table->decimal('bill_amount', 12, 2)->default(0);   // what we owe (purchase / opening)
            $table->decimal('amount_paid', 12, 2)->default(0);   // what we paid
            $table->unsignedInteger('payment_account')->nullable(); // payments.id, null = cash
            $table->string('description', 255)->nullable();
            $table->date('transaction_date');
            $table->timestamps();

            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
            $table->index(['supplier_id', 'transaction_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('supplier_ledgers');
    }
}
