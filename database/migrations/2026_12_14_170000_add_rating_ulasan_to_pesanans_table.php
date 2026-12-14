<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            // Bintang 1-5 dari pelanggan; NULL = pesanan belum dinilai
            $table->unsignedTinyInteger('rating_ulasan')->nullable();
        });

        DB::statement('ALTER TABLE pesanans ADD CONSTRAINT chk_pesanans_rating_ulasan CHECK (rating_ulasan IS NULL OR rating_ulasan BETWEEN 1 AND 5)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pesanans DROP CONSTRAINT IF EXISTS chk_pesanans_rating_ulasan');

        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn('rating_ulasan');
        });
    }
};
