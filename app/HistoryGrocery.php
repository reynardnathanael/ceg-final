<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HistoryGrocery extends Model
{
	protected $table = 'history_grocery';
	
	public function barang(){
		return $this->belongsTo('App\Barang', 'barang_id', 'id');
	}

	public function bulan(){
		return $this->belongsTo('App\Bulan', 'bulan_id', 'id');
	}
}
