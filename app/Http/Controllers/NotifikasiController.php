<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesanan;

class NotifikasiController extends Controller
{
    public function index()
    {
        Pesanan::expireStaleOrders();

        $notifikasis = Notifikasi::where('user_id', auth()->id())
            ->with('pesanan.fnbOwner')
            ->latest()
            ->get();

        // Riwayat pesanan tetap tersedia jika push notification gagal
        $pesanans = Pesanan::where('user_id', auth()->id())
            ->where('status', '!=', 'Keranjang')
            ->with('fnbOwner')
            ->latest()
            ->get();

        return view('customer.activity', compact(
            'notifikasis',
            'pesanans'
        ));
    }

    public function read($id)
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->whereHas('pesanan', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->findOrFail($id);

        if ($notifikasi->read_at === null) {
            $notifikasi->update([
                'read_at' => now(),
            ]);
        }

        return redirect()->to(
            route('customer.pengiriman', $notifikasi->pesanan_id) . '#ulasan'
        );
    }
}
