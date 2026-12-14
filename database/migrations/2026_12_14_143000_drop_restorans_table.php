<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Lepas relasi restoran_id dari daftar_makanans
        if (Schema::hasTable('daftar_makanans') && Schema::hasColumn('daftar_makanans', 'restoran_id')) {
            Schema::table('daftar_makanans', function (Blueprint $table) {
                $table->dropConstrainedForeignId('restoran_id');
            });
        }

        // 2. Lepas FK restoran_id dari produk_mitras agar tabel restorans bisa dihapus
        if (Schema::hasTable('produk_mitras') && Schema::hasColumn('produk_mitras', 'restoran_id')) {
            Schema::table('produk_mitras', function (Blueprint $table) {
                $table->dropForeign(['restoran_id']);
                $table->unsignedBigInteger('restoran_id')->nullable()->change();
            });

            // Bersihkan ID lama yang mengacu ke restorans jika tidak ada di users
            $validUserIds = DB::table('users')->pluck('id')->all();
            if (!empty($validUserIds)) {
                DB::table('produk_mitras')
                    ->whereNotIn('restoran_id', $validUserIds)
                    ->update(['restoran_id' => $validUserIds[0]]);
            } else {
                DB::table('produk_mitras')->update(['restoran_id' => null]);
            }
        }

        // 3. Hapus tabel restorans
        Schema::dropIfExists('restorans');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('restorans')) {
            Schema::create('restorans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_resto', 50);
                $table->string('alamat', 100);
                $table->decimal('jarak', 5, 2)->default(0);
                $table->decimal('rating', 2, 1)->default(0);
                $table->string('gambar')->nullable();
                $table->timestamps();
            });
        }
    }
};
