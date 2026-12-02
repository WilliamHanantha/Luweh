<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Halaman Order FnB Owner:
     * tampilkan pesanan milik resto ini yang statusnya 'new' atau 'assigned' (belum diambil courier dari resto).
     */
    public function order()
    {
        $pesanans = Pesanan::with(['customer', 'itemPesanans.daftarMakanan'])
            ->when(auth()->check(), fn ($q) => $q->where('fnb_user_id', auth()->id()))
            ->whereIn('status', ['new', 'assigned'])
            ->orderBy('id', 'asc')
            ->get();

        return view('fnb-owner.order', compact('pesanans'));
    }

    /**
     * Halaman History FnB Owner:
     * tampilkan pesanan milik resto ini yang sudah 'picked up' atau 'completed'.
     */
    public function history()
    {
        $pesanans = Pesanan::with(['customer', 'itemPesanans.daftarMakanan'])
            ->when(auth()->check(), fn ($q) => $q->where('fnb_user_id', auth()->id()))
            ->whereIn('status', ['picked up', 'completed', 'complete'])
            ->orderByDesc('updated_at')
            ->get();

        return view('fnb-owner.history', compact('pesanans'));
    }

    /**
     * AJAX / POST: FnB Owner menekan Picked Up by Driver/Courier -> status menjadi 'picked up'.
     */
    public function updateStatusDriver(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status !== 'assigned') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan belum diambil oleh courier (status harus assigned).',
            ], 422);
        }

        $pesanan->update(['status' => 'picked up']);

        return response()->json([
            'success'    => true,
            'message'    => 'Status pesanan berhasil diperbarui.',
            'pesanan_id' => $pesanan->id,
        ]);
    }
}
