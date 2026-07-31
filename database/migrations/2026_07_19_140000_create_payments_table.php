<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');
            $table->string('method', 40); // easypaisa, jazzcash, bank_account
            $table->string('name', 120);  // e.g. Shop EasyPaisa, HBL Business
            $table->string('account_no', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['method', 'is_active']);
        });

        $now = date('Y-m-d H:i:s');

        DB::table('payments')->insert([
            ['method' => 'easypaisa', 'name' => 'Shop EasyPaisa', 'account_no' => '0300-1111111', 'is_active' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'easypaisa', 'name' => 'Hafiz EasyPaisa', 'account_no' => '0321-2222222', 'is_active' => 1, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'jazzcash', 'name' => 'Main JazzCash', 'account_no' => '0300-3333333', 'is_active' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'jazzcash', 'name' => 'Shop JazzCash', 'account_no' => '0312-4444444', 'is_active' => 1, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'bank_account', 'name' => 'HBL Business Current', 'account_no' => '****1234', 'is_active' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'bank_account', 'name' => 'Meezan Current', 'account_no' => '****5678', 'is_active' => 1, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['method' => 'bank_account', 'name' => 'UBL Savings', 'account_no' => '****9012', 'is_active' => 1, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
