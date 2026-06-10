<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Tampilkan riwayat transaksi
     */
    public function index()
    {
        $user = Auth::user();
        
        // Karyawan hanya bisa melihat transaksinya sendiri, Superadmin bisa melihat semua
        if ($user->isSuperAdmin()) {
            $transaksis = Transaksi::with(['barang', 'user'])->orderBy('created_at', 'desc')->get();
        } else {
            $transaksis = Transaksi::with(['barang', 'user'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Tampilkan form catat transaksi
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('transaksi.create', compact('barangs'));
    }

    /**
     * Simpan transaksi baru dan sesuaikan stock barang
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah_barang' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'session' => 'required|integer|min:1',
            'date_session' => 'required|date',
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);

        // Jika transaksi keluar, pastikan stok mencukupi
        if ($validated['jenis_transaksi'] === 'keluar' && $barang->jumlah_barang < $validated['jumlah_barang']) {
            return back()->withErrors([
                'jumlah_barang' => 'Stok tidak mencukupi. Stok saat ini untuk ' . $barang->nama_barang . ' adalah ' . $barang->jumlah_barang . '.',
            ])->withInput();
        }

        // Jalankan transaksi database
        DB::transaction(function () use ($validated, $barang) {
            // 1. Simpan Log Transaksi
            $transaksi = new Transaksi();
            $transaksi->barang_id = $validated['barang_id'];
            $transaksi->user_id = Auth::id();
            $transaksi->jenis_transaksi = $validated['jenis_transaksi'];
            $transaksi->jumlah_barang = $validated['jumlah_barang'];
            $transaksi->tanggal = $validated['tanggal'];
            $transaksi->session = $validated['session'];
            $transaksi->waktu = now()->toTimeString(); // time stamp (time)
            $transaksi->date_session = $validated['date_session'];
            $transaksi->save();

            // 2. Sesuaikan Stok Barang
            if ($validated['jenis_transaksi'] === 'masuk') {
                $barang->jumlah_barang += $validated['jumlah_barang'];
            } else {
                $barang->jumlah_barang -= $validated['jumlah_barang'];
            }
            $barang->save();
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dicatat!');
    }
}
