<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventorisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventoris', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('users_id');
			$table->foreign('users_id')->references('id')->on('users');
			$table->unsignedBigInteger('barang_id');
			$table->foreign('barang_id')->references('id')->on('barang');
			$table->double('tdk_terpakai');
			$table->double('terpakai');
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
        Schema::dropIfExists('inventoris');
    }
}
