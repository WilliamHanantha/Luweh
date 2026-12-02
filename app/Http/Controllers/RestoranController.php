<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    public function index(Request $request)
    {
        // Keluar dari Food List (kembali ke Customer Home): kosongkan keranjang lokal
        session()->forget(['order_cart', 'order_method']);

        $search = trim((string) $request->query('search', ''));

        $restorans = User::where('role', 'fnb-owner')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_resto', 'like', '%' . $search . '%')
                        ->orWhere('alamat_resto', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('rating')
            ->get();

        return view('customer.customer-home', [
            'restorans' => $restorans,
            'search' => $search,
        ]);
    }
}
