<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PengirimanController extends Controller
{
    public function show($id)
    {
        Pesanan::expireStaleOrders();

        // Hanya menampilkan pesanan milik pelanggan yang login
        $pesanan = Pesanan::with([
            'fnbOwner',
            'itemPesanans.daftarMakanan'
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $kurir = User::find($pesanan->courier_user_id);

        $isDelivery = $pesanan->metode_pengiriman === 'Delivery';

        $jarak = $pesanan->jarak ?? $pesanan->fnbOwner?->jarak;

        // Mengikuti rumus estimasi pada OrderNowController
        $estimasiMenit = !$isDelivery ? 10 :
            ($jarak === null ? 30 :
                max(15, (int) round((10 + $jarak * 6) / 5) * 5));

        $statusLabel = match ($pesanan->status) {
            'new' => $isDelivery ? 'Mencari Kurir' : 'Menunggu Diambil',
            'assigned' => 'Kurir Ditemukan',
            'picked up' => 'Dalam Pengiriman',
            'completed', 'complete' => $isDelivery ? 'Pesanan Sampai' : 'Pesanan Diambil',
            'canceled', 'cancelled' => 'Pesanan Dibatalkan',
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

    public function cancel($id)
    {
        $cancelled = DB::transaction(function () use ($id) {
            $pesanan = Pesanan::where('id', $id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya bisa dibatalkan jika status masih 'new' dan belum diambil kurir
            if ($pesanan->status !== 'new' || $pesanan->courier_user_id !== null) {
                return false;
            }

            $pesanan->restoreFoodStock();
            $pesanan->update([
                'status' => 'canceled',
            ]);

            return true;
        });

        if (!$cancelled) {
            return redirect()
                ->route('customer.pengiriman', $id)
                ->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diambil oleh kurir.');
        }

        return redirect()
            ->route('customer.activity')
            ->with('success', 'Pesanan berhasil dibatalkan dan stok makanan telah dikembalikan.');
    }
}
