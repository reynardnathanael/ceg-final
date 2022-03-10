<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransaksiThrift extends Model
{
    protected $primaryKey = 'barang_id';
    protected $table = 'transaksi_thrift';

    public function barang()
    {
        return $this->belongsTo('App\Barang', 'barang_id', 'id');
    }
}
