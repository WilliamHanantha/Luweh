<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kontribusi;
use App\Models\ProdukMitra;
use App\Models\DaftarMakanan;
use App\Models\PenukaranPoin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenukaranPoinController extends Controller
{
    /**
     * Ensure only authenticated couriers can redeem points.
     */
    private function courier(): User
    {
        $courier = auth()->user();

        abort_unless(
            $courier instanceof User &&
            in_array($courier->role, ['courrier', 'courier'], true),
            403,
            'Akses hanya tersedia untuk kurir.'
        );

        return $courier;
    }

    /**
     * Synchronize contribution balance with users.point.
     * users.point is the primary balance.
     */
    private function contributionFor(User $courier): Kontribusi
    {
        $points = $courier->point !== null
            ? max(0, (int) round((float) $courier->point))
            : 0;

        $kontribusi = Kontribusi::firstOrCreate(
            ['user_id' => $courier->id],
            ['total_point' => $points]
        );

        if (
            $courier->point !== null &&
            (int) $kontribusi->total_point !== $points
        ) {
            $kontribusi->total_point = $points;
            $kontribusi->save();
        }

        return $kontribusi;
    }

    /**
     * UC14 - Display available rewards and food.
     */
    public function index()
    {
        $courier = $this->courier();

        $kontribusi = $this->contributionFor($courier);

        // Existing partner rewards.
        $produkMitras = ProdukMitra::with('restoran')
            ->where('status', true)
            ->orderBy('poin_dibutuhkan')
            ->get();

        // Food posted today by FnB owners.
        $makanans = DaftarMakanan::with('penjual')
            ->where('status', true)
            ->where('stok', '>', 0)
            ->whereNotNull('posted_at')
            ->whereDate('posted_at', today()->toDateString())
            ->orderBy('harga')
            ->get();

        return view('courier.redeempoints', compact(
            'courier',
            'kontribusi',
            'produkMitras',
            'makanans'
        ));
    }

    /**
     * Display redemption confirmation.
     *
     * type=food    : FnB food
     * type=partner : Partner reward
     */
    public function confirm(Request $request, $id)
    {
        $courier = $this->courier();

        $kontribusi = $this->contributionFor($courier);

        $type = $request->query('type', 'partner');

        abort_unless(
            in_array($type, ['food', 'partner'], true),
            404
        );

        $makanan = null;
        $produkMitra = null;
        $penukaran = null;
        $canRedeem = false;

        if ($type === 'food') {

            $makanan = DaftarMakanan::with('penjual')
                ->findOrFail($id);

            $postedToday =
                $makanan->posted_at !== null &&
                $makanan->posted_at->toDateString()
                    === today()->toDateString();

            $canRedeem =
                $postedToday &&
                $makanan->status &&
                $makanan->stok > 0 &&
                $kontribusi->total_point >=
                    $makanan->poin_dibutuhkan;

            if ($request->filled('receipt')) {
                $penukaran = PenukaranPoin::with(
                    'daftarMakanan.penjual'
                )
                    ->where('user_id', $courier->id)
                    ->where('daftar_makanan_id', $makanan->id)
                    ->findOrFail($request->query('receipt'));
            }

        } else {

            $produkMitra = ProdukMitra::with('restoran')
                ->findOrFail($id);

            $canRedeem =
                $produkMitra->status &&
                $produkMitra->stok > 0 &&
                $kontribusi->total_point >=
                    $produkMitra->poin_dibutuhkan;

            if ($request->filled('receipt')) {
                $penukaran = PenukaranPoin::with(
                    'produkMitra.restoran'
                )
                    ->where('user_id', $courier->id)
                    ->where('produk_mitra_id', $produkMitra->id)
                    ->findOrFail($request->query('receipt'));
            }
        }

        return view('courier.redeem-confirm', compact(
            'courier',
            'kontribusi',
            'makanan',
            'produkMitra',
            'type',
            'canRedeem',
            'penukaran'
        ));
    }

    /**
     * Process food or partner redemption.
     */
    public function redeem(Request $request, $id)
    {
        $courier = $this->courier();

        $request->validate([
            'type' => 'nullable|in:food,partner',
        ]);

        $type = $request->input('type', 'partner');

        // Ensure contribution record exists.
        $this->contributionFor($courier);

        $penukaran = DB::transaction(function () use (
            $courier,
            $id,
            $type
        ) {

            // Lock courier balance.
            $lockedCourier = User::whereKey($courier->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Lock contribution record.
            $kontribusi = Kontribusi::where(
                'user_id',
                $courier->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $balance = $lockedCourier->point !== null
                ? max(0, (int) round(
                    (float) $lockedCourier->point
                ))
                : (int) $kontribusi->total_point;

            $makanan = null;
            $produkMitra = null;

            if ($type === 'food') {

                // Lock selected food.
                $makanan = DaftarMakanan::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $postedToday =
                    $makanan->posted_at !== null &&
                    $makanan->posted_at->toDateString()
                        === today()->toDateString();

                abort_unless(
                    $makanan->status &&
                    $makanan->stok > 0 &&
                    $postedToday,
                    409,
                    'Makanan sudah tidak tersedia atau bukan posting hari ini.'
                );

                // Calculate points from current food price.
                $pointsUsed = $makanan->poin_dibutuhkan;

            } elseif ($type === 'partner') {

                // Lock selected partner product.
                $produkMitra = ProdukMitra::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $produkMitra->status &&
                    $produkMitra->stok > 0,
                    409,
                    'Produk partner sedang tidak tersedia.'
                );

                $pointsUsed = (int) $produkMitra->poin_dibutuhkan;

            } else {

                abort(422, 'Jenis penukaran tidak valid.');
            }

            // Check contribution balance.
            abort_if(
                $balance < $pointsUsed,
                422,
                'Poin kontribusi kamu tidak mencukupi.'
            );

            $remainingPoints = $balance - $pointsUsed;

            // Update both balance records.
            $lockedCourier->point = $remainingPoints;
            $lockedCourier->save();

            $kontribusi->total_point = $remainingPoints;
            $kontribusi->save();

            if ($type === 'food') {

                // Reduce food stock.
                $makanan->stok = (int) $makanan->stok - 1;
                $makanan->save();

                // Record food redemption.
                return PenukaranPoin::create([
                    'user_id' => $courier->id,
                    'produk_mitra_id' => null,
                    'daftar_makanan_id' => $makanan->id,
                    'jumlah_poin_digunakan' => $pointsUsed,
                ]);

            } else {

                // Reduce partner product stock.
                $produkMitra->stok =
                    (int) $produkMitra->stok - 1;

                $produkMitra->save();

                // Record partner redemption.
                return PenukaranPoin::create([
                    'user_id' => $courier->id,
                    'produk_mitra_id' => $produkMitra->id,
                    'daftar_makanan_id' => null,
                    'jumlah_poin_digunakan' => $pointsUsed,
                ]);
            }
        });

        // Display receipt on confirmation page.
        return redirect()->route('courier.redeem.confirm', [
            'id' => $id,
            'type' => $type,
            'receipt' => $penukaran->id,
        ])->with(
            'success',
            'Penukaran poin berhasil!'
        );
    }
}
