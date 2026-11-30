<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductPriceRangesTable extends Migration
{
    public function up()
    {
        Schema::create('product_price_ranges', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 40)->unique(); // spacer_nh, clip_nh, spacer_sts, clip_sts
            $table->string('label', 80);
            $table->decimal('min_price', 10, 2);
            $table->decimal('max_price', 10, 2);
            $table->timestamps();
        });

        $now = date('Y-m-d H:i:s');

        DB::table('product_price_ranges')->insert([
            ['code' => 'spacer_nh', 'label' => 'Spacer NH', 'min_price' => 45, 'max_price' => 250, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'clip_nh', 'label' => 'Clip NH', 'min_price' => 180, 'max_price' => 350, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'spacer_sts', 'label' => 'Spacer STS', 'min_price' => 18, 'max_price' => 120, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'clip_sts', 'label' => 'Clip STS', 'min_price' => 130, 'max_price' => 260, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('product_price_ranges');
    }
}
