<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Inventoris extends Model
{
	protected $table = 'inventoris';
	
	public function barang()
	{
		return $this->belongsTo('App\Barang', 'barang_id', 'id');
	}
}
