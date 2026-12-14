<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('users', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('users', 'point')) {
                $table->decimal('point', 8, 1)->nullable();
            }
            if (!Schema::hasColumn('users', 'food_saved')) {
                $table->decimal('food_saved', 8, 2)->nullable();
            }
            if (!Schema::hasColumn('users', 'setuju_tukar_point')) {
                $table->boolean('setuju_tukar_point')->default(false);
            }
        });

        Schema::table('daftar_makanans', function (Blueprint $table) {
            if (!Schema::hasColumn('daftar_makanans', 'berat_gram')) {
                $table->integer('berat_gram')->default(250)->after('deskripsi');
            }
        });

        Schema::table('pesanans', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanans', 'jarak')) {
                $table->decimal('jarak', 6, 2)->default(1.00)->after('alamat_pengiriman');
            }
            if (!Schema::hasColumn('pesanans', 'total_berat_makanan')) {
                $table->integer('total_berat_makanan')->default(0)->after('jarak');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(
                ['latitude', 'longitude', 'point', 'food_saved', 'setuju_tukar_point'],
                fn ($c) => Schema::hasColumn('users', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('daftar_makanans', function (Blueprint $table) {
            if (Schema::hasColumn('daftar_makanans', 'berat_gram')) {
                $table->dropColumn('berat_gram');
            }
        });

        Schema::table('pesanans', function (Blueprint $table) {
            $cols = array_filter(
                ['jarak', 'total_berat_makanan'],
                fn ($c) => Schema::hasColumn('pesanans', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
