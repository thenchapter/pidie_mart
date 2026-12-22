<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('toko', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->text('alamat');
            $table->string('kecamatan', 100);
            $table->decimal('lintang', 10, 7)->nullable();
            $table->decimal('bujur', 10, 7)->nullable();
            $table->time('jam_buka');
            $table->time('jam_tutup');
            $table->decimal('ongkir_dasar', 12, 2)->default(0);
            $table->decimal('km_dasar', 5, 2)->default(0);
            $table->decimal('ongkir_per_km', 12, 2)->default(0);
            $table->decimal('km_maksimal', 5, 2)->default(10);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('toko'); }
};