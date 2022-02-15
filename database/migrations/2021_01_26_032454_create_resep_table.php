<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResepTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resep', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('produk_id');
			$table->foreign('produk_id')->references('id')->on('barang');
			$table->unsignedBigInteger('bahan_id');
			$table->foreign('bahan_id')->references('id')->on('barang');
			$table->double('jml');
			$table->enum('status', ['primer', 'sekunder']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resep');
    }
}
