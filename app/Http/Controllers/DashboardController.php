<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // General stats
        $totalItems = Barang::count();
        $outOfStock = Barang::where('jumlah_barang', 0)->count();
        
        // Transaction counts
        if ($user->isSuperAdmin()) {
            $totalMasuk = Transaksi::where('jenis_transaksi', 'masuk')->count();
            $totalKeluar = Transaksi::where('jenis_transaksi', 'keluar')->count();
            $recentTrans = Transaksi::with(['barang', 'user'])->orderBy('created_at', 'desc')->limit(5)->get();
        } else {
            $totalMasuk = Transaksi::where('jenis_transaksi', 'masuk')->where('user_id', $user->id)->count();
            $totalKeluar = Transaksi::where('jenis_transaksi', 'keluar')->where('user_id', $user->id)->count();
            $recentTrans = Transaksi::with(['barang', 'user'])->where('user_id', $user->id)->orderBy('created_at', 'desc')->limit(5)->get();
        }

        return view('dashboard', compact(
            'totalItems',
            'outOfStock',
            'totalMasuk',
            'totalKeluar',
            'recentTrans'
        ));
    }
}
