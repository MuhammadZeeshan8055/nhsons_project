<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaymentFieldsToLedgersTable extends Migration
{
    public function up()
    {
        Schema::table('ledgers', function (Blueprint $table) {
            $table->string('payment_method', 40)->nullable()->after('amount_paid');
            $table->unsignedInteger('payment_account')->nullable()->after('payment_method');
        });

        if (Schema::hasTable('ledger_payments')) {
            $rows = DB::table('ledger_payments')
                ->orderBy('ledger_id')
                ->orderBy('id')
                ->get()
                ->groupBy('ledger_id');

            foreach ($rows as $ledgerId => $payments) {
                $first = $payments->first();
                DB::table('ledgers')
                    ->where('id', $ledgerId)
                    ->update([
                        'payment_method' => $first->payment_method,
                        'payment_account' => $first->payment_account,
                    ]);
            }

            Schema::dropIfExists('ledger_payments');
        }
    }

    public function down()
    {
        Schema::table('ledgers', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_account']);
        });
    }
}
