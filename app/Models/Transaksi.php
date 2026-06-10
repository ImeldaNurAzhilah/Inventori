<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'barang_id',
    'user_id',
    'jenis_transaksi',
    'jumlah_barang',
    'tanggal',
    'session',
    'waktu',
    'date_session'
])]
class Transaksi extends Model
{
    use HasFactory;

    /**
     * Relasi ke Barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    /**
     * Relasi ke User (Karyawan/Superadmin yang menginput)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
