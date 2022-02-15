<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteColumnInBulanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bulan', function (Blueprint $table) {
            $table->dropColumn('harga_dist');
        });

		Schema::table('harga_jual_produk', function (Blueprint $table) {
            $table->enum('tipe', ['jual', 'dist'])->after('produk_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bulan', function (Blueprint $table) {
            //
        });
    }
}
