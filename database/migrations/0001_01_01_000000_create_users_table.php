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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('username', 50)->unique();
            $table->string('email', 50)->unique();
            $table->string('no_telepon', 50)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['fnb-owner', 'customer', 'courrier', 'courier'])->default('customer')->index();

            // fnb-owner
            $table->string('nama_resto', 50)->nullable();
            $table->string('alamat_resto', 100)->nullable();
            $table->decimal('rating', 2, 1)->nullable();
            $table->string('gambar')->nullable();
            // customer
            $table->string('alamat', 100)->nullable();
            // courrier
            $table->string('vehicle_type', 30)->nullable();

            $table->rememberToken();
            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE users ADD CONSTRAINT chk_role CHECK (
                (role = 'fnb-owner' AND nama_resto IS NOT NULL AND alamat_resto IS NOT NULL AND alamat IS NULL AND vehicle_type IS NULL) OR
                (role = 'customer' AND alamat IS NOT NULL AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL AND vehicle_type IS NULL) OR
                (role IN ('courrier', 'courier') AND vehicle_type IS NOT NULL AND nama_resto IS NULL AND alamat_resto IS NULL AND rating IS NULL AND gambar IS NULL AND alamat IS NULL)
            )
        ");

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
