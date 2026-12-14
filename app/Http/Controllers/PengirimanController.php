<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;

class PengirimanController extends Controller
{
    public function show($id)
    {
        // Hanya menampilkan pesanan milik pelanggan yang login
        $pesanan = Pesanan::with([
            'fnbOwner',
            'itemPesanans.daftarMakanan'
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $kurir = User::find($pesanan->courier_user_id);

        $isDelivery = $pesanan->metode_pengiriman === 'Delivery';

        $jarak = $pesanan->fnbOwner?->jarak;

        // Mengikuti rumus estimasi pada OrderNowController
        $estimasiMenit = !$isDelivery ? 10 :
            ($jarak === null ? 30 :
                max(15, (int) round((10 + $jarak * 6) / 5) * 5));

        $statusLabel = match ($pesanan->status) {
            'new' => $isDelivery ? 'Mencari Kurir' : 'Menunggu Diambil',
            'assigned' => 'Kurir Ditemukan',
            'picked up' => 'Dalam Pengiriman',
            'completed', 'complete' => $isDelivery ? 'Pesanan Sampai' : 'Pesanan Diambil',
            'cancelled' => 'Pesanan Dibatalkan',
            default => 'Status: ' . $pesanan->status,
        };

        return view('customer.pengiriman', compact(
            'pesanan',
            'kurir',
            'isDelivery',
            'estimasiMenit',
            'statusLabel'
        ));
    }
}
