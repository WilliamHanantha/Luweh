<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * UC06: berat per porsi (gram) untuk menghitung total makanan yang diselamatkan.
     * Nullable: makanan tanpa berat dihitung 250 gram per porsi di MilestoneController.
     */
    public function up(): void
    {
        Schema::table('daftar_makanans', function (Blueprint $table) {
            $table->unsignedInteger('berat_gram')->nullable();
        });

        // Isi otomatis dari deskripsi lama, misalnya "Weight (per item): 350 gr" -> 350
        DB::table('daftar_makanans')
            ->select('id', 'deskripsi')
            ->whereNotNull('deskripsi')
            ->orderBy('id')
            ->each(function ($makanan) {
                if (preg_match('/(\d+)\s*(gr|gram|g)\b/i', $makanan->deskripsi, $cocok)) {
                    DB::table('daftar_makanans')
                        ->where('id', $makanan->id)
                        ->update(['berat_gram' => (int) $cocok[1]]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('daftar_makanans', function (Blueprint $table) {
            $table->dropColumn('berat_gram');
        });
    }
};
