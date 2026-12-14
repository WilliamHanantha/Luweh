<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu email boleh dipakai satu akun customer dan satu akun kurir.
     * Aturan "pemilik restoran tidak boleh berbagi email" dijaga di AuthController.
     */
    public function up(): void
    {
        $roleGrup = "CASE WHEN role IN ('courier', 'courrier') THEN 'courier' ELSE role END";

        // Pastikan belum ada email ganda dalam role yang sama (termasuk beda huruf besar/kecil)
        $ganda = DB::table('users')
            ->selectRaw("LOWER(email) AS email_kecil, {$roleGrup} AS grup, COUNT(*) AS jumlah")
            ->groupByRaw("LOWER(email), {$roleGrup}")
            ->havingRaw('COUNT(*) > 1')
            ->get();

        if ($ganda->isNotEmpty()) {
            $daftar = $ganda->map(fn ($g) => $g->email_kecil . ' (' . $g->grup . ' x' . $g->jumlah . ')')->implode(', ');
            throw new RuntimeException('Ada email ganda dalam role yang sama, rapikan dulu: ' . $daftar);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX users_email_role_unique ON users (LOWER(email), ({$roleGrup}))");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->unique(['email', 'role'], 'users_email_role_unique');
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_email_role_unique');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_email_role_unique');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unique('email');
        });
    }
};
