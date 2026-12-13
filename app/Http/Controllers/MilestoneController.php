<?php

namespace App\Http\Controllers;

use App\Models\Kontribusi;
use App\Models\SertifikatDigital;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MilestoneController extends Controller
{
    // Berat bawaan per porsi (gram) untuk makanan yang belum diisi berat_gram
    private const BERAT_BAWAAN_GRAM = 250;

    // UC07: syarat sertifikat (25 kg makanan diselamatkan ATAU 100 poin)
    private const SYARAT_FOOD_SAVED_KG = 25;
    private const SYARAT_POIN = 100;

    // UC06: halaman Milestone menampilkan statistik kontribusi akun yang login
    public function index()
    {
        $user = auth()->user();

        [$foodSaved, $points] = $this->statistik($user);

        return view('milestone', [
            'foodSaved' => $foodSaved,
            'points'    => $points,
            'isCourier' => $this->isCourier($user),
            // UC06 alur a: belum ada kontribusi sama sekali
            'belumAdaKontribusi' => $foodSaved == 0 && $points == 0,
            // UC07: tombol Download Certificate aktif jika memenuhi salah satu syarat
            'eligible'  => $this->memenuhiSyarat($foodSaved, $points),
            'syaratFoodSaved' => self::SYARAT_FOOD_SAVED_KG,
            'syaratPoin' => self::SYARAT_POIN,
        ]);
    }

    // UC07: unduh sertifikat (memakai perhitungan yang sama dengan UC06)
    public function downloadCertificate(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
        ]);

        $namaPenerima = trim($validated['nama_penerima']);
        $user = auth()->user();

        // Verifikasi ulang akumulasi kontribusi sebelum menerbitkan sertifikat
        [$totalFoodSaved, $totalPoin] = $this->statistik($user);

        abort_unless(
            $this->memenuhiSyarat($totalFoodSaved, $totalPoin),
            403,
            'Kontribusi belum memenuhi syarat sertifikat.'
        );

        // Sertifikat dicatat pada data kontribusi milik akun ini
        $kontribusi = Kontribusi::firstOrCreate(
            ['user_id' => $user->id],
            ['total_point' => 0]
        );

        $tanggal = now();

        // Menghasilkan PDF dari template Blade
        $pdf = Pdf::loadView('certificates.luweh', [
            'namaPenerima'   => $namaPenerima,
            'totalFoodSaved' => $totalFoodSaved,
            'totalPoin'      => $totalPoin,
            'tanggalTerbit'  => $tanggal->format('d-m-Y'),
        ])->setPaper('a4', 'landscape');

        // Nama file unik untuk setiap penerbitan
        $filePath = 'certificates/' . Str::uuid() . '.pdf';

        $saved = Storage::disk('local')->put($filePath, $pdf->output());

        abort_unless($saved, 500, 'Gagal menyimpan sertifikat.');

        try {
            // Menyimpan riwayat penerbitan sertifikat
            SertifikatDigital::create([
                'kontribusi_id'    => $kontribusi->id,
                'nama_penerima'    => $namaPenerima,
                'total_food_saved' => $totalFoodSaved,
                'file_path'        => $filePath,
                'issued_at'        => $tanggal,
            ]);
        } catch (\Throwable $e) {
            // Hapus file jika penyimpanan riwayat gagal
            Storage::disk('local')->delete($filePath);
            throw $e;
        }

        return Storage::disk('local')->download($filePath, 'Sertifikat-Kontribusi-LUWEH.pdf');
    }

    /**
     * Statistik kontribusi sebuah akun: [total food saved (kg), total poin].
     * - Food saved dihitung dari pesanan yang sudah selesai (completed):
     *   jumlah porsi x berat per porsi. Pelanggan dari pesanan yang ia pesan,
     *   kurir dari pesanan yang ia antar.
     * - Poin dibaca dari tabel kontribusis (bertambah saat kurir menyelesaikan antaran).
     */
    private function statistik(User $user): array
    {
        $kolomPemilik = $this->isCourier($user) ? 'pesanans.courier_user_id' : 'pesanans.user_id';

        $totalGram = DB::table('item_pesanans')
            ->join('pesanans', 'pesanans.id', '=', 'item_pesanans.pesanan_id')
            ->join('daftar_makanans', 'daftar_makanans.id', '=', 'item_pesanans.daftar_makanan_id')
            ->where($kolomPemilik, $user->id)
            ->whereIn('pesanans.status', ['completed', 'complete'])
            ->sum(DB::raw('item_pesanans.kuantitas * COALESCE(daftar_makanans.berat_gram, ' . self::BERAT_BAWAAN_GRAM . ')'));

        // Gram -> kilogram, satu angka di belakang koma
        $foodSavedKg = round(((float) $totalGram) / 1000, 1);

        $points = (int) (Kontribusi::where('user_id', $user->id)->value('total_point') ?? 0);

        return [$foodSavedKg, $points];
    }

    private function memenuhiSyarat(float $foodSaved, int $points): bool
    {
        return $foodSaved >= self::SYARAT_FOOD_SAVED_KG || $points >= self::SYARAT_POIN;
    }

    private function isCourier(User $user): bool
    {
        return in_array($user->role, ['courrier', 'courier'], true);
    }
}
