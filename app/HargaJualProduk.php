<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HargaJualProduk extends Model
{
	protected $table = 'harga_jual_produk';
	
	public function bulan(){
		return $this->belongsTo('App\Bulan', 'bulan_id', 'id');
	}

	public function produk(){
		return $this->belongsTo('App\Barang', 'produk_id', 'id');
	}
}
