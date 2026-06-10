<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Tampilkan semua barang
     */
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang', 'asc')->get();
        return view('barang.index', compact('barangs'));
    }

    /**
     * Simpan barang baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomer_barang' => 'required|integer|unique:barangs,nomer_barang',
            'nama_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer|min:0',
            'jenis_barang' => 'required|in:Elektronik,Alat Tulis,Pakaian,Makanan,Lainnya',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Update barang
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nomer_barang' => 'required|integer|unique:barangs,nomer_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer|min:0',
            'jenis_barang' => 'required|in:Elektronik,Alat Tulis,Pakaian,Makanan,Lainnya',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Hapus barang
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
