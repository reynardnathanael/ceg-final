<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoryBankTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('history_bank', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('users_id');
			$table->foreign('users_id')->references('id')->on('users');
			$table->unsignedBigInteger('bulan_id');
			$table->foreign('bulan_id')->references('id')->on('bulan');
			$table->integer('transaksi_ke');
			$table->enum('status', ['pinjam', 'bayar']);
			$table->double('harga');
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
        Schema::dropIfExists('history_bank');
    }
}
