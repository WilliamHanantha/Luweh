<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kontribusi;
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
     * UC14 - Display available food rewards.
     */
    public function index()
    {
        $courier = $this->courier();

        $kontribusi = $this->contributionFor($courier);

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
            'makanans'
        ));
    }

    /**
     * Display redemption confirmation for FnB food.
     */
    public function confirm(Request $request, $id)
    {
        $courier = $this->courier();

        $kontribusi = $this->contributionFor($courier);

        $type = $request->query('type', 'food');

        abort_unless(
            $type === 'food',
            404
        );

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

        $penukaran = null;
        if ($request->filled('receipt')) {
            $penukaran = PenukaranPoin::with(
                'daftarMakanan.penjual'
            )
                ->where('user_id', $courier->id)
                ->where('daftar_makanan_id', $makanan->id)
                ->findOrFail($request->query('receipt'));
        }

        return view('courier.redeem-confirm', compact(
            'courier',
            'kontribusi',
            'makanan',
            'type',
            'canRedeem',
            'penukaran'
        ));
    }

    /**
     * Process food redemption.
     */
    public function redeem(Request $request, $id)
    {
        $courier = $this->courier();

        $request->validate([
            'type' => 'nullable|in:food',
        ]);

        $type = $request->input('type', 'food');

        // Ensure contribution record exists.
        $this->contributionFor($courier);

        $penukaran = DB::transaction(function () use (
            $courier,
            $id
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

            // Reduce food stock.
            $makanan->stok = max(0, (int) $makanan->stok - 1);
            if ($makanan->stok === 0) {
                $makanan->status = false;
            }
            $makanan->save();

            // Record food redemption.
            return PenukaranPoin::create([
                'user_id' => $courier->id,
                'daftar_makanan_id' => $makanan->id,
                'jumlah_poin_digunakan' => $pointsUsed,
            ]);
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
