<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
	protected $table = 'resep';
	
	public function produk(){
		return $this->belongsTo('App\Barang', 'produk_id', 'id');
	}

	public function bahan(){
		return $this->belongsTo('App\Barang', 'bahan_id', 'id');
	}
}
