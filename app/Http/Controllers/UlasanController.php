<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.integer'  => 'Rating tidak valid.',
            'rating.between'  => 'Rating harus antara 1 sampai 5 bintang.',
        ]);

        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($id);

        $kembali = route('customer.pengiriman', $pesanan->id) . '#ulasan';

        if (!in_array($pesanan->status, ['completed', 'complete'], true)) {
            return redirect($kembali)
                ->with('error', 'Penilaian hanya bisa diberikan setelah pesanan selesai.');
        }

        if (!$pesanan->fnb_user_id) {
            return redirect($kembali)
                ->with('error', 'Restoran untuk pesanan ini tidak ditemukan.');
        }

        $tersimpan = DB::transaction(function () use ($pesanan, $data) {
            // Kunci baris pesanan agar dua klik bersamaan tidak menilai dua kali
            $terkunci = Pesanan::whereKey($pesanan->id)->lockForUpdate()->first();

            if ($terkunci->rating_ulasan !== null) {
                return false;
            }

            $terkunci->update(['rating_ulasan' => (int) $data['rating']]);

            // Rating restoran = rata-rata bintang semua pesanannya yang sudah dinilai
            $rataRata = Pesanan::where('fnb_user_id', $terkunci->fnb_user_id)
                ->whereNotNull('rating_ulasan')
                ->avg('rating_ulasan');

            User::where('id', $terkunci->fnb_user_id)
                ->update(['rating' => round((float) $rataRata, 1)]);

            return true;
        });

        if (!$tersimpan) {
            return redirect($kembali)
                ->with('error', 'Pesanan ini sudah pernah kamu nilai.');
        }

        return redirect($kembali)
            ->with('success', 'Terima kasih! Penilaianmu sudah tersimpan.');
    }
}
