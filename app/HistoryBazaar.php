<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HistoryBazaar extends Model
{
    protected $table = 'history_bazaar';

    public function barang()
    {
        return $this->belongsTo('App\Barang', 'barang_id', 'id');
    }

    public function bulan()
    {
        return $this->belongsTo('App\Bulan', 'bulan_id', 'id');
    }
}
