<?php

namespace App\Http\Controllers;

use App\Models\DaftarMakanan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderNowController extends Controller
{
    // Delivery hanya untuk restoran yang jaraknya paling jauh 10 km (kasihan kurir)
    private const BATAS_DELIVERY_KM = 10;

    // Waktu restoran mengemas makanan surplus yang sudah jadi (menit)
    private const MENIT_PERSIAPAN = 10;

    // Waktu tempuh kurir per km (menit): ±10 km/jam rata-rata di jalan kota, termasuk lampu merah dan macet
    private const MENIT_PER_KM = 6;

    // Estimasi Delivery paling cepat (menit), agar jarak sangat dekat tetap realistis
    private const MENIT_DELIVERY_MINIMAL = 15;

    public function index()
    {
        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        $grup = collect();
        $subtotal = 0;
        $kembaliUrl = $fnbUserId ? url('/food-list/' . $fnbUserId) : url('/customer-home');

        if (!empty($cartItems)) {
            $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
            $namaResto = User::where('role', 'fnb-owner')->pluck('nama_resto', 'id');

            $items = collect();
            foreach ($cartItems as $makananId => $qty) {
                $makanan = $makanans->get($makananId);
                if (!$makanan || $qty <= 0) {
                    continue;
                }
                $subtotal += $makanan->harga * $qty;
                $items->push((object) [
                    'id'            => $makanan->id,
                    'daftarMakanan' => $makanan,
                    'kuantitas'     => (int) $qty,
                ]);
            }

            if ($items->isNotEmpty()) {
                $grup = $items
                    ->groupBy(fn($item) => $item->daftarMakanan->penjual_id ?? $fnbUserId)
                    ->map(fn($groupItems, $ownerId) => [
                        'nama'  => $namaResto[$ownerId] ?? 'Restaurant',
                        'items' => $groupItems,
                    ]);
            }
        }

        $fnbOwner = $fnbUserId ? User::find($fnbUserId) : null;

        return view('customer.order-now', [
            'grup'             => $grup,
            'subtotal'         => $subtotal,
            'customer'         => auth()->user(),
            'kembaliUrl'       => $kembaliUrl,
            'deliveryTersedia' => $this->bolehDelivery($fnbOwner),
            'batasDelivery'    => self::BATAS_DELIVERY_KM,
        ]);
    }

    public function tambah($id)
    {
        $cart = session('order_cart', []);
        $items = $cart['items'] ?? [];

        if (isset($items[$id])) {
            $makanan = DaftarMakanan::find($id);
            $maxStok = $makanan ? (int) $makanan->stok : $items[$id];
            if ($items[$id] < $maxStok) {
                $items[$id]++;
            }
            $cart['items'] = $items;
            session(['order_cart' => $cart]);
        }

        return redirect('/order-now');
    }

    public function kurang($id)
    {
        $cart = session('order_cart', []);
        $items = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (isset($items[$id])) {
            if ($items[$id] > 1) {
                $items[$id]--;
            } else {
                unset($items[$id]);
            }

            if (empty($items)) {
                session()->forget(['order_cart', 'order_method']);
                return redirect($fnbUserId ? '/food-list/' . $fnbUserId : '/customer-home');
            }

            $cart['items'] = $items;
            session(['order_cart' => $cart]);
        }

        return redirect('/order-now');
    }

    // UC03: pelanggan memperbarui alamat & koordinat peta (dari Order Now maupun Your Order)
    public function updateAddress(Request $request)
    {
        $validated = $request->validate([
            'alamat'    => ['required', 'string', 'max:100'],
            'latitude'  => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $data = ['alamat' => $validated['alamat']];
        if (array_key_exists('latitude', $validated) && $validated['latitude'] !== null) {
            $data['latitude'] = $validated['latitude'];
        }
        if (array_key_exists('longitude', $validated) && $validated['longitude'] !== null) {
            $data['longitude'] = $validated['longitude'];
        }

        auth()->user()->update($data);

        // Kembali ke halaman asal (Order Now atau Your Order)
        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    // UC03: halaman Confirm Order (Your Order) setelah memilih Pick-Up / Delivery
    public function yourOrder(Request $request)
    {
        if ($request->isMethod('post')) {
            $method = $request->input('metode_pengiriman', 'Delivery');
            session(['order_method' => in_array($method, ['Pick Up', 'Delivery'], true) ? $method : 'Delivery']);

            // Sinkronkan kuantitas lokal terbaru dari halaman Order Now jika dikirim
            if ($request->has('items') && is_array($request->input('items'))) {
                $cart = session('order_cart', []);
                $rawItems = $request->input('items');
                $makanans = DaftarMakanan::whereIn('id', array_keys($rawItems))->get()->keyBy('id');
                $updatedItems = [];
                foreach ($rawItems as $makananId => $qty) {
                    $q = (int) $qty;
                    $makanan = $makanans->get((int) $makananId);
                    if ($q > 0 && $makanan && $makanan->status && (int) $makanan->stok > 0) {
                        $updatedItems[(int) $makananId] = min($q, (int) $makanan->stok);
                    }
                }
                $cart['items'] = $updatedItems;
                session(['order_cart' => $cart]);
            }
        }

        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (empty($cartItems)) {
            return redirect('/customer-home');
        }

        $method = session('order_method', 'Delivery');
        $fnbOwner = User::find($fnbUserId);

        // Restoran lebih dari 5 km: Delivery ditolak, kembali ke Order Now
        if ($method === 'Delivery' && !$this->bolehDelivery($fnbOwner)) {
            session()->forget('order_method');
            return redirect('/order-now')->with('pesan', $this->pesanTerlaluJauh());
        }

        [$items, $price] = $this->rincianKeranjang($cartItems);
        $customer = auth()->user();
        $calculatedDistance = ($customer && $fnbOwner) ? $customer->distanceKmTo($fnbOwner) : null;

        return view('customer.your-order', [
            'method'             => $method,
            'fnbOwner'           => $fnbOwner,
            'customer'           => $customer,
            'items'              => $items,
            'price'              => $price,
            // LUWEH tanpa ongkir: kurir (Food Hero) mendapat poin, bukan ongkos kirim
            'totalPrice'         => $price,
            'estimasiMenit'      => $this->estimasiMenit($method, $fnbOwner),
            'calculatedDistance' => $calculatedDistance,
        ]);
    }

    // UC03: tombol Confirm Order -> simpan pesanan ke database
    public function confirmOrder(Request $request)
    {
        $cart = session('order_cart', []);
        $cartItems = $cart['items'] ?? [];
        $fnbUserId = $cart['fnb_user_id'] ?? null;

        if (empty($cartItems)) {
            return redirect('/customer-home');
        }

        $method = session('order_method', 'Delivery');
        $fnbOwner = User::find($fnbUserId);
        $customer = auth()->user();

        // Dicek lagi di server agar aturan 10 km tidak bisa diakali
        if ($method === 'Delivery' && !$this->bolehDelivery($fnbOwner)) {
            session()->forget('order_method');
            return redirect('/order-now')->with('pesan', $this->pesanTerlaluJauh());
        }

        // UC03 alur b: Delivery tanpa alamat -> pesanan tidak dibuat, tampilkan pop up
        if ($method === 'Delivery' && blank($customer->alamat)) {
            return redirect()->route('order.your-order')
                ->with('pesan', 'Isi alamat pengiriman terlebih dahulu.');
        }

        $alamatPengiriman = $method === 'Delivery'
            ? $customer->alamat
            : ($fnbOwner->alamat_resto ?? '-');

        $jarak = $customer->distanceKmTo($fnbOwner) ?? (float) ($fnbOwner->jarak ?? 1.0);

        $pesanan = DB::transaction(function () use ($cartItems, $fnbUserId, $customer, $method, $alamatPengiriman, $jarak) {
            $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Simpan pesanan ke database dengan status 'new'
            $pesanan = Pesanan::create([
                'user_id'             => $customer->id,
                'fnb_user_id'         => $fnbUserId,
                'status'              => 'new',
                'metode_pengiriman'   => $method,
                'alamat_pengiriman'   => $alamatPengiriman,
                'jarak'               => $jarak,
                'total_berat_makanan' => 0,
                'nama_penerima'       => $customer->username ?? $customer->name ?? 'Customer',
                'total_harga'         => 0,
            ]);

            $price = 0;
            $totalBeratGram = 0;
            $createdCount = 0;
            foreach ($cartItems as $makananId => $qty) {
                $makanan = $makanans->get($makananId);
                if (!$makanan || !$makanan->status || $qty <= 0 || $makanan->stok <= 0) {
                    continue;
                }

                $validQty = min((int) $qty, (int) $makanan->stok);
                $beratItem = (int) ($makanan->berat_gram ?? 250);

                ItemPesanan::create([
                    'pesanan_id'        => $pesanan->id,
                    'daftar_makanan_id' => $makanan->id,
                    'kuantitas'         => $validQty,
                ]);
                $createdCount++;

                // Kurangi stok makanan sesuai kuantitas pesanan customer
                $sisaStok = max(0, (int) $makanan->stok - $validQty);
                $makanan->stok = $sisaStok;
                if ($sisaStok === 0) {
                    $makanan->status = false;
                }
                $makanan->save();

                $price += $makanan->harga * $validQty;
                $totalBeratGram += $beratItem * $validQty;
            }

            if ($createdCount === 0) {
                $pesanan->delete();
                return null;
            }

            $pesanan->update([
                'total_berat_makanan' => $totalBeratGram,
                'total_harga'         => $price,
            ]);

            return $pesanan;
            });

        if (!$pesanan) {
            session()->forget(['order_cart', 'order_method']);
            return redirect('/customer-home')->with('pesan', 'Maaf, stok makanan yang dipilih sudah habis.');
        }

        // Bersihkan cart lokal setelah order dikonfirmasi
        session()->forget(['order_cart', 'order_method']);

        return redirect()->route('customer.pengiriman', $pesanan->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    // Delivery boleh jika jarak restoran <= 10 km. Jarak kosong = belum diketahui, tetap diizinkan.
    private function bolehDelivery(?User $fnbOwner): bool
    {
        if ($fnbOwner === null) {
            return true;
        }

        $customer = auth()->user();
        $dist = ($customer ? $customer->distanceKmTo($fnbOwner) : null) ?? ($fnbOwner->jarak !== null ? (float) $fnbOwner->jarak : null);

        if ($dist === null) {
            return true;
        }

        return $dist <= self::BATAS_DELIVERY_KM;
    }

    private function pesanTerlaluJauh(): string
    {
        return 'Restoran berjarak lebih dari ' . self::BATAS_DELIVERY_KM . ' km, pesanan hanya bisa Pick-Up.';
    }

    // Estimasi waktu (menit):
    // Pick-Up  = waktu persiapan
    // Delivery = persiapan + jarak x menit per km, dibulatkan ke kelipatan 5 terdekat, minimal 15 menit
    private function estimasiMenit(string $method, ?User $fnbOwner): int
    {
        if ($method !== 'Delivery') {
            return self::MENIT_PERSIAPAN;
        }

        $customer = auth()->user();
        $dist = ($customer ? $customer->distanceKmTo($fnbOwner) : null)
            ?? ($fnbOwner && $fnbOwner->jarak !== null ? (float) $fnbOwner->jarak : null);

        if ($dist === null) {
            return 30; // jarak belum diketahui: pakai perkiraan umum
        }

        $menit = self::MENIT_PERSIAPAN + $dist * self::MENIT_PER_KM;

        // Bulatkan ke kelipatan 5 terdekat (misalnya 19 -> 20, 17 -> 15)
        $menit = (int) (round($menit / 5) * 5);

        return max(self::MENIT_DELIVERY_MINIMAL, $menit);
    }

    // Daftar makanan di keranjang beserta subtotal, dan total harga
    private function rincianKeranjang(array $cartItems): array
    {
        $makanans = DaftarMakanan::whereIn('id', array_keys($cartItems))->get()->keyBy('id');

        $items = collect();
        $price = 0;

        foreach ($cartItems as $makananId => $qty) {
            $makanan = $makanans->get($makananId);
            if (!$makanan || $qty <= 0) {
                continue;
            }

            $subtotal = $makanan->harga * $qty;
            $price += $subtotal;

            $items->push((object) [
                'makanan'   => $makanan,
                'kuantitas' => (int) $qty,
                'subtotal'  => $subtotal,
            ]);
        }

        return [$items, $price];
    }
}
