<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah atribut akun sesuai Domain Model CDR (hlm. 10).
     * Semua nullable agar data dan seeder yang sudah ada tidak rusak.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->nullable()->unique();
            }
            if (!Schema::hasColumn('users', 'no_telp')) {
                $table->string('no_telp', 50)->nullable();
            }
            if (!Schema::hasColumn('users', 'loc_detail')) {
                $table->string('loc_detail', 50)->nullable();   // Akun Pelanggan
            }
            if (!Schema::hasColumn('users', 'vehicle_type')) {
                $table->string('vehicle_type', 50)->nullable(); // Akun Kurir
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'no_telp', 'loc_detail', 'vehicle_type']);
        });
    }
};
