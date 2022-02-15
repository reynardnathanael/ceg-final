<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToHargaJualProdukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('harga_jual_produk', function (Blueprint $table) {
            $table->unsignedBigInteger('produk_id')->after('bulan_id');
			$table->foreign('produk_id')->references('id')->on('barang');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('harga_jual_produk', function (Blueprint $table) {
            //
        });
    }
}
