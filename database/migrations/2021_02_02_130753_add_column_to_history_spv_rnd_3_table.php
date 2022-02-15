<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToHistorySpvRnd3Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('history_spv_rnd', function (Blueprint $table) {
            $table->enum('value', ['benar', 'salah'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('history_spv_rnd', function (Blueprint $table) {
            $table->dropColumn('value');
        });
    }
}
