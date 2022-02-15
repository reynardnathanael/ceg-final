<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToHistorySaldoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('history_saldo', function (Blueprint $table) {
			$table->double('saldo_lama')->after('saldo');
			$table->double('saldo_baru')->after('saldo_lama');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('history_saldo', function (Blueprint $table) {
			$table->dropColumn('saldo_lama');
			$table->dropColumn('saldo_baru');
        });
    }
}
