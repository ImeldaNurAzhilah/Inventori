<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Superadmin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@inventori.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        // Create Karyawan
        User::create([
            'name' => 'Karyawan Staff',
            'email' => 'karyawan@inventori.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        // Create Sample Inventory Items (Barang)
        Barang::create([
            'nomer_barang' => 1001,
            'nama_barang' => 'Laptop Lenovo ThinkPad',
            'jumlah_barang' => 15,
            'jenis_barang' => 'Elektronik',
        ]);

        Barang::create([
            'nomer_barang' => 1002,
            'nama_barang' => 'Buku Catatan A5',
            'jumlah_barang' => 120,
            'jenis_barang' => 'Alat Tulis',
        ]);

        Barang::create([
            'nomer_barang' => 1003,
            'nama_barang' => 'Printer HP LaserJet',
            'jumlah_barang' => 5,
            'jenis_barang' => 'Elektronik',
        ]);

        Barang::create([
            'nomer_barang' => 1004,
            'nama_barang' => 'Kursi Kantor Ergonomis',
            'jumlah_barang' => 20,
            'jenis_barang' => 'Lainnya',
        ]);
    }
}
