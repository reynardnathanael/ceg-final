<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
	protected $table = 'barang';
	
	public function harga_jual_produk(){
		return $this->hasMany('App\HargaJualProduk', 'produk_id', 'id');
	}
}
