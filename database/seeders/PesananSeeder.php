<?php

namespace Database\Seeders;

use App\Models\DaftarMakanan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = \App\Models\User::where('role', 'fnb-owner')->value('id');

        $makanans = [
            ['nama_makanan' => 'Nasi Goreng', 'penjual_id' => $ownerId, 'deskripsi' => 'Nasi goreng sisa produksi hari ini', 'harga' => 10000, 'stok' => 5, 'status' => true],
            ['nama_makanan' => 'Mie Ayam', 'penjual_id' => $ownerId, 'deskripsi' => 'Mie ayam sisa produksi hari ini', 'harga' => 8000, 'stok' => 5, 'status' => true],
        ];

        $ids = [];
        foreach ($makanans as $m) {
            $ids[] = DaftarMakanan::firstOrCreate(['nama_makanan' => $m['nama_makanan']], $m)->id;
        }

        $pesanan = Pesanan::firstOrCreate(
            ['status' => 'new'],
            ['fnb_user_id' => $ownerId]
        );

        foreach ($ids as $id) {
            ItemPesanan::firstOrCreate(
                ['pesanan_id' => $pesanan->id, 'daftar_makanan_id' => $id],
                ['kuantitas' => 1]
            );
        }
    }
}
