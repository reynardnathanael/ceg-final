<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HistoryBank extends Model
{
	protected $table = 'history_bank';
	
	public function bulan(){
		return $this->belongsTo('App\Bulan', 'bulan_id', 'id');
	}
}
