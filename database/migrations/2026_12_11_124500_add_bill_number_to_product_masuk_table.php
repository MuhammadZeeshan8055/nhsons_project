<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBillNumberToProductMasukTable extends Migration
{
    public function up()
    {
        Schema::table('product_masuk', function (Blueprint $table) {
            $table->string('bill_number')->nullable()->after('id');
        });

        // Old rows: keep same supplier+date as one bill
        $rows = DB::table('product_masuk')->whereNull('bill_number')->orderBy('id')->get();
        $groups = [];
        foreach ($rows as $row) {
            $key = $row->supplier_id . '|' . $row->tanggal;
            $groups[$key][] = $row->id;
        }
        foreach ($groups as $key => $ids) {
            $billNumber = 'PIN-OLD-' . $ids[0];
            DB::table('product_masuk')->whereIn('id', $ids)->update(['bill_number' => $billNumber]);
        }
    }

    public function down()
    {
        Schema::table('product_masuk', function (Blueprint $table) {
            $table->dropColumn('bill_number');
        });
    }
}
