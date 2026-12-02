<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    /**
     * Halaman Food Hero: menampilkan pesanan berstatus 'new' yang belum diambil courier manapun.
     */
    public function foodHero()
    {
        $pesanans = Pesanan::with(['fnbOwner', 'customer', 'restoran', 'itemPesanans.daftarMakanan'])
            ->where('status', 'new')
            ->whereNull('courier_user_id')
            ->orderBy('id', 'asc')
            ->get();

        return view('courier.foodhero', compact('pesanans'));
    }

    /**
     * Courier menekan Pick This Order:
     * status berubah menjadi 'assigned' dan courier_user_id diisi ID courier yang login
     * agar tidak bisa diambil courier lain.
     */
    public function pickOrder(Request $request, $id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('status', 'new')
            ->whereNull('courier_user_id')
            ->firstOrFail();

        $pesanan->update([
            'status'          => 'assigned',
            'courier_user_id' => auth()->id(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'      => true,
                'message'      => 'Pesanan #' . $pesanan->id . ' berhasil diambil untuk diantar!',
                'redirect_url' => route('courier.activity'),
            ]);
        }

        return redirect()->route('courier.activity')->with('success', 'Pesanan #' . $pesanan->id . ' berhasil diambil untuk diantar!');
    }

    /**
     * Halaman Activity: menampilkan pesanan milik courier ini yang sedang aktif ('assigned' atau 'picked up').
     */
    public function activity()
    {
        $pesanans = Pesanan::with(['fnbOwner', 'customer', 'restoran', 'itemPesanans.daftarMakanan'])
            ->where('courier_user_id', auth()->id())
            ->whereIn('status', ['assigned', 'picked up'])
            ->orderByDesc('updated_at')
            ->get();

        return view('courier.activity', compact('pesanans'));
    }

    /**
     * Courier menekan Delivered: status berubah menjadi 'completed'
     * dan pesanan masuk ke riwayat (History).
     */
    public function deliverOrder(Request $request, $id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('courier_user_id', auth()->id())
            ->firstOrFail();

        $pesanan->update([
            'status' => 'completed',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesanan #' . $pesanan->id . ' telah sampai dan selesai diantar!',
                'status'  => 'completed',
            ]);
        }

        return redirect()->route('courier.activity')->with('success', 'Pesanan #' . $pesanan->id . ' telah sampai dan selesai diantar!');
    }

    /**
     * Halaman History kurir: menampilkan pesanan milik courier ini yang sudah 'completed'.
     */
    public function history()
    {
        $pesanans = Pesanan::with(['fnbOwner', 'customer', 'restoran', 'itemPesanans.daftarMakanan'])
            ->where('courier_user_id', auth()->id())
            ->whereIn('status', ['completed', 'complete'])
            ->orderByDesc('updated_at')
            ->get();

        return view('courier.history', compact('pesanans'));
    }
}
