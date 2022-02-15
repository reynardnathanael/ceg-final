<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoryFactoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('history_factory', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('users_id');
			$table->foreign('users_id')->references('id')->on('users');
			$table->unsignedBigInteger('barang_id');
			$table->foreign('barang_id')->references('id')->on('barang');
			$table->unsignedBigInteger('bulan_id');
			$table->foreign('bulan_id')->references('id')->on('bulan');
			$table->enum('status', ['pakai', 'hasil']);
			$table->integer('jml');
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
        Schema::dropIfExists('history_factory');
    }
}
