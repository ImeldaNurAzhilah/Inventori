<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nomer_barang', 'nama_barang', 'jumlah_barang', 'jenis_barang'])]
class Barang extends Model
{
    use HasFactory;

    /**
     * Relasi ke Transaksi
     */
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
