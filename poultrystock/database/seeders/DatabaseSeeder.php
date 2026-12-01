<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            [
                'nama' => 'Budi Budiman (Owner)',
                'username' => 'owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
            ],
            [
                'nama' => 'Admin Gudang Dapot',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'nama' => 'Staf Produksi RPA',
                'username' => 'produksi',
                'password' => Hash::make('produksi123'),
                'role' => 'produksi',
            ],
        ]);

        DB::table('suppliers')->insertOrIgnore([
            [
                'id_supplier' => 1,
                'nama_supplier' => 'PT Ternak Sejahtera Subang',
                'alamat' => 'Jl. Raya Purwadadi, Subang',
                'no_telepon' => '081234567890',
            ],
        ]);

        DB::table('bahan_baku')->insertOrIgnore([
            [
                'id_bahan' => 1,
                'nama_bahan' => 'Ayam Broiler Hidup',
                'jenis_bahan' => 'Utama',
                'satuan' => 'ekor / kg',
                'stok_ekor' => 1000,
                'stok_kg' => 1800.00,
            ],
        ]);
    }
}
