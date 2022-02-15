<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HistorySpvRnd extends Model
{
	protected $table = 'history_spv_rnd';
	
	public function produk(){
		return $this->belongsTo('App\Barang', 'produk_id', 'id');
	}

	public function bulan(){
		return $this->belongsTo('App\Bulan', 'bulan_id', 'id');
	}
}
