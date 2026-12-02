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
            $table->string('username', 50)->nullable()->unique();
            $table->string('no_telp', 50)->nullable();
            $table->string('loc_detail', 50)->nullable();   // Akun Pelanggan
            $table->string('vehicle_type', 50)->nullable(); // Akun Kurir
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
