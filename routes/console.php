<?php

use App\Models\Pesanan;
use App\Models\DaftarMakanan;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Artisan::command('orders:expire', function () {
    $batasWaktu = now()->subMinutes(15);
    $jumlah = 0;

    $orders = Pesanan::where('status', 'new')
        ->where('metode_pengiriman', 'Delivery')
        ->whereNull('courier_user_id')
        ->where('created_at', '<=', $batasWaktu)
        ->pluck('id');

    foreach ($orders as $id) {
        $dibatalkan = DB::transaction(function () use ($id, $batasWaktu) {
            $pesanan = Pesanan::where('id', $id)
                ->where('status', 'new')
                ->where('metode_pengiriman', 'Delivery')
                ->whereNull('courier_user_id')
                ->where('created_at', '<=', $batasWaktu)
                ->lockForUpdate()
                ->first();

            if (!$pesanan) {
                return false;
            }

            // Kembalikan stok makanan
            foreach ($pesanan->itemPesanans as $item) {
                DaftarMakanan::where('id', $item->daftar_makanan_id)
                    ->increment('stok', $item->kuantitas);
            }

            $pesanan->update([
                'status' => 'cancelled',
            ]);

            return true;
        }, 3);

        if ($dibatalkan) {
            $jumlah++;
        }
    }

    $this->info($jumlah . ' pesanan dibatalkan.');
})->purpose('Membatalkan pesanan tanpa kurir selama 15 menit');

Schedule::command('orders:expire')->everyMinute();
