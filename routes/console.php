<?php

use App\Models\Pesanan;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Artisan::command('orders:expire', function () {
    $jumlah = Pesanan::expireStaleOrders();

    $this->info($jumlah . ' pesanan dibatalkan.');
})->purpose('Membatalkan pesanan tanpa kurir selama ' . Pesanan::EXPIRE_MINUTES . ' menit');

Schedule::command('orders:expire')->everyMinute();
