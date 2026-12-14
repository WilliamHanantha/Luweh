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
        DB::table('users')->whereNull('point')->update(['point' => 0]);
        DB::table('users')->whereNull('food_saved')->update(['food_saved' => 0]);

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('point', 8, 1)->default(0)->change();
            $table->decimal('food_saved', 8, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('point', 8, 1)->nullable()->default(null)->change();
            $table->decimal('food_saved', 8, 2)->nullable()->default(null)->change();
        });
    }
};
