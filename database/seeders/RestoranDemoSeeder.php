<?php

namespace Database\Seeders;

use App\Models\DaftarMakanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UC01: data demo restoran (akun fnb-owner) beserta menu aktifnya.
 * Aman dijalankan ulang: akun dicari lewat email, menu lewat penjual + nama makanan.
 */
class RestoranDemoSeeder extends Seeder
{
    public function run(): void
    {
        $restorans = [
            [
                'nama_resto' => 'Depot Bu Rudy', 'alamat_resto' => 'Jl. Dharmahusada No. 140, Surabaya',
                'rating' => 4.7, 'jarak' => 3.10,
                'menu' => [
                    ['Nasi Udang Bu Rudy', 'Nasi, udang goreng, sambal bawang', 15000, 7, 'nasi-goreng.png'],
                    ['Nasi Campur Sambal Bawang', 'Nasi campur lauk harian', 13000, 5, 'nasi-goreng.png'],
                ],
            ],
            [
                'nama_resto' => 'Lontong Balap Pak Gendut', 'alamat_resto' => 'Jl. Kranggan No. 60, Surabaya',
                'rating' => 4.5, 'jarak' => 6.80,
                'menu' => [
                    ['Lontong Balap', 'Lontong, tauge, lentho, petis', 10000, 9, 'soto-ayam.svg'],
                    ['Sate Kerang', 'Sate kerang bumbu kecap', 8000, 6, 'sate-ayam.svg'],
                ],
            ],
            [
                'nama_resto' => 'Rawon Setan Mbak Endang', 'alamat_resto' => 'Jl. Embong Malang No. 78, Surabaya',
                'rating' => 4.6, 'jarak' => 5.00,
                'menu' => [
                    ['Rawon Daging', 'Rawon kuah hitam dengan daging sapi', 18000, 6, 'soto-ayam.svg'],
                    ['Empal Goreng', 'Empal sapi goreng manis gurih', 12000, 4, 'sate-ayam.svg'],
                ],
            ],
            [
                'nama_resto' => 'Kedai Kopi Keputih', 'alamat_resto' => 'Jl. Keputih Tegal No. 12, Surabaya',
                'rating' => 4.3, 'jarak' => 0.30,
                'menu' => [
                    ['Roti Bakar Cokelat', 'Roti bakar isi cokelat keju', 9000, 10, 'food-placeholder.svg'],
                    ['Mie Goreng Telur', 'Mie goreng dengan telur ceplok', 11000, 8, 'mie-goreng.svg'],
                ],
            ],
            [
                'nama_resto' => 'Bakery Mulyosari', 'alamat_resto' => 'Jl. Mulyosari Utara No. 88, Surabaya',
                'rating' => 4.9, 'jarak' => 1.50,
                'menu' => [
                    ['Roti Sobek Pandan', 'Roti sobek isi selai pandan', 12000, 12, 'food-placeholder.svg'],
                    ['Donat Gula', 'Donat lembut taburan gula halus', 4000, 20, 'food-placeholder.svg'],
                ],
            ],
            [
                'nama_resto' => 'Penyetan Cak Kholiq', 'alamat_resto' => 'Jl. Kejawan Putih Tambak No. 5, Surabaya',
                'rating' => 4.4, 'jarak' => 0.90,
                'menu' => [
                    ['Ayam Penyet', 'Ayam goreng penyet sambal terasi', 14000, 7, 'ayam-geprek.svg'],
                    ['Tempe Penyet', 'Tempe dan tahu penyet sambal', 8000, 9, 'ayam-geprek.svg'],
                ],
            ],
            [
                'nama_resto' => 'Hotel Santika Pastry Corner', 'alamat_resto' => 'Jl. Raya Kertajaya Indah No. 9, Surabaya',
                'rating' => 4.8, 'jarak' => 2.20,
                'menu' => [
                    ['Croissant Butter', 'Croissant mentega sisa produksi hari ini', 15000, 6, 'food-placeholder.svg'],
                    ['Nasi Goreng Hotel', 'Nasi goreng spesial ala hotel', 20000, 4, 'nasi-goreng.png'],
                ],
            ],
            [
                'nama_resto' => 'Warung Sate Pak Ri', 'alamat_resto' => 'Jl. Gebang Lor No. 33, Surabaya',
                'rating' => 4.2, 'jarak' => 1.80,
                'menu' => [
                    ['Sate Ayam 10 Tusuk', 'Sate ayam bumbu kacang', 16000, 8, 'sate-ayam.svg'],
                    ['Gule Kambing', 'Gule kambing kuah santan', 22000, 3, 'soto-ayam.svg'],
                ],
            ],
        ];

        foreach ($restorans as $i => $r) {
            $nomor = $i + 1;

            $owner = User::firstOrCreate(
                ['email' => "resto{$nomor}@luweh.test"],
                [
                    'name'         => $r['nama_resto'],
                    'username'     => "resto_demo_{$nomor}",
                    'password'     => Hash::make('password'),
                    'role'         => 'fnb-owner',
                    'nama_resto'   => $r['nama_resto'],
                    'alamat_resto' => $r['alamat_resto'],
                    'rating'       => $r['rating'],
                ]
            );

            // jarak belum ada di $fillable User, jadi diisi lewat query langsung
            User::whereKey($owner->id)->update(['jarak' => $r['jarak']]);

            foreach ($r['menu'] as [$nama, $deskripsi, $harga, $stok, $gambar]) {
                DaftarMakanan::updateOrCreate(
                    ['penjual_id' => $owner->id, 'nama_makanan' => $nama],
                    [
                        'deskripsi' => $deskripsi,
                        'harga'     => $harga,
                        'stok'      => $stok,
                        'status'    => true,
                        'image'     => 'assets/images/' . $gambar,
                    ]
                );
            }
        }
    }
}
