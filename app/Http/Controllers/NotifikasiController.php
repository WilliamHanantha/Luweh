<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        // Orders adalah tab awal; notifikasi memiliki daftar terpisah.
        $activeTab = $request->query('tab') === 'notifications' ? 'notifications' : 'orders';
        $notificationFilter = $request->query('filter') === 'all' ? 'all' : 'unread';

        // Pertahankan mekanisme timeout pesanan pada tab Orders.
        if ($activeTab === 'orders') {
            Pesanan::expireStaleOrders();
        }

        $notificationQuery = Notifikasi::where('user_id', auth()->id());
        $unreadCount = (clone $notificationQuery)->whereNull('read_at')->count();

        $notifikasis = null;
        $pesanans = null;

        if ($activeTab === 'notifications') {
            if ($notificationFilter === 'unread') {
                $notificationQuery->whereNull('read_at');
            }

            $notifikasis = $notificationQuery
                ->with('pesanan.fnbOwner')
                ->latest()->orderByDesc('id')
                ->paginate(8)
                ->appends(['tab' => 'notifications', 'filter' => $notificationFilter]);
        } else {
            // Riwayat pesanan tetap tersedia jika push notification gagal.
            $pesanans = Pesanan::where('user_id', auth()->id())
                ->where('status', '!=', 'Keranjang')
                ->with('fnbOwner')
                ->latest()->orderByDesc('id')
                ->paginate(8)
                ->appends(['tab' => 'orders']);
        }

        return view('customer.activity', compact(
            'activeTab',
            'notificationFilter',
            'unreadCount',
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
