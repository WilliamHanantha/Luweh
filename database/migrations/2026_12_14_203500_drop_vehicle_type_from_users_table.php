<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom vehicle_type dari tabel users beserta referensi pada constraint chk_role.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS chk_role');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE users DROP CHECK chk_role');
        }

        if (Schema::hasColumn('users', 'vehicle_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('vehicle_type');
            });
        }

        if (in_array($driver, ['pgsql', 'mysql', 'mariadb'], true)) {
            DB::statement("
                ALTER TABLE users ADD CONSTRAINT chk_role CHECK (
                    (role = 'fnb-owner' AND nama_resto IS NOT NULL AND alamat_resto IS NOT NULL AND alamat IS NULL) OR
                    (role = 'customer' AND alamat IS NOT NULL AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL) OR
                    (role IN ('courrier', 'courier') AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL AND alamat IS NULL)
                )
            ");
        }
    }

    /**
     * Kembalikan kolom vehicle_type pada tabel users.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS chk_role');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE users DROP CHECK chk_role');
        }

        if (!Schema::hasColumn('users', 'vehicle_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('vehicle_type', 30)->nullable()->after('alamat');
            });
        }

        if (in_array($driver, ['pgsql', 'mysql', 'mariadb'], true)) {
            DB::statement("
                ALTER TABLE users ADD CONSTRAINT chk_role CHECK (
                    (role = 'fnb-owner' AND nama_resto IS NOT NULL AND alamat_resto IS NOT NULL AND alamat IS NULL AND vehicle_type IS NULL) OR
                    (role = 'customer' AND alamat IS NOT NULL AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL AND vehicle_type IS NULL) OR
                    (role IN ('courrier', 'courier') AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL AND alamat IS NULL)
                )
            ");
        }
    }
};
