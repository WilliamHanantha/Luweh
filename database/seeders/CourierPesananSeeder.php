<?php

namespace Database\Seeders;

use App\Models\DaftarMakanan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;

class CourierPesananSeeder extends Seeder
{
    /**
     * Seed 5 dummy pesanans untuk Food Hero & Activity Kurir
     */
    public function run(): void
    {
        // 5 Pesanan dummy untuk Food Hero & Activity
        $pesananDummy = [
            [
                'resto'             => 'Nasi Goreng Bu Ida',
                'nama_penerima'     => 'Ahmad Fauzi',
                'alamat_pengiriman' => 'Jl. Kepuh Tegalsari Timur No. 1',
                'status'            => 'picked up',
                'metode_pengiriman' => 'Delivery',
                'ongkir'            => 5000,
                'total_harga'       => 25000,
            ],
            [
                'resto'             => 'Sinar Djaya Resto',
                'nama_penerima'     => 'Budi Santoso',
                'alamat_pengiriman' => 'Jl. Dukuh Kupang No. 7',
                'status'            => 'picked up',
                'metode_pengiriman' => 'Delivery',
                'ongkir'            => 5000,
                'total_harga'       => 35000,
            ],
            [
                'resto'             => 'Warung Pak Harto',
                'nama_penerima'     => 'Siti Rahayu',
                'alamat_pengiriman' => 'Jl. Nginden Semolo No. 15',
                'status'            => 'picked up',
                'metode_pengiriman' => 'Delivery',
                'ongkir'            => 5000,
                'total_harga'       => 20000,
            ],
            [
                'resto'             => 'Royal Kitchen',
                'nama_penerima'     => 'Dewi Lestari',
                'alamat_pengiriman' => 'Jl. Raya ITS Blok C No. 3',
                'status'            => 'on-delivery',
                'metode_pengiriman' => 'Delivery',
                'ongkir'            => 5000,
                'total_harga'       => 45000,
            ],
            [
                'resto'             => 'Ayam Bakar Wong Solo',
                'nama_penerima'     => 'Eko Prasetyo',
                'alamat_pengiriman' => 'Jl. Arif Rahman Hakim No. 12',
                'status'            => 'completed',
                'metode_pengiriman' => 'Delivery',
                'ongkir'            => 5000,
                'total_harga'       => 30000,
            ],
        ];

        $ownerId = \App\Models\User::where('role', 'fnb-owner')->value('id');

        // Pastikan ada sampel makanan di daftar_makanans untuk item_pesanans
        $sampleMakanan = DaftarMakanan::first() ?? DaftarMakanan::create([
            'penjual_id'   => $ownerId,
            'nama_makanan' => 'Nasi Goreng Spesial',
            'deskripsi'    => 'Nasi goreng lezat dengan bumbu rempah pilihan',
            'harga'        => 20000,
            'stok'         => 10,
            'status'       => true,
            'gambar'       => 'assets/images/nasi-goreng.png',
        ]);

        foreach ($pesananDummy as $pData) {
            // Cek apakah pesanan untuk penerima ini sudah ada
            $pesanan = Pesanan::firstOrCreate(
                [
                    'nama_penerima' => $pData['nama_penerima'],
                ],
                [
                    'fnb_user_id'       => $ownerId,
                    'alamat_pengiriman' => $pData['alamat_pengiriman'],
                    'status'            => $pData['status'],
                    'metode_pengiriman' => $pData['metode_pengiriman'],
                    'ongkir'            => $pData['ongkir'],
                    'total_harga'       => $pData['total_harga'],
                ]
            );

            // Update field jika sudah ada agar sesuai dengan seeder
            $pesanan->update([
                'fnb_user_id'       => $ownerId,
                'alamat_pengiriman' => $pData['alamat_pengiriman'],
                'status'            => $pData['status'],
                'metode_pengiriman' => $pData['metode_pengiriman'],
                'ongkir'            => $pData['ongkir'],
                'total_harga'       => $pData['total_harga'],
            ]);

            // Pastikan relasi item_pesanans terhubung
            ItemPesanan::firstOrCreate(
                [
                    'pesanan_id'        => $pesanan->id,
                    'daftar_makanan_id' => $sampleMakanan->id,
                ],
                [
                    'kuantitas' => 1,
                ]
            );
        }
    }
}
