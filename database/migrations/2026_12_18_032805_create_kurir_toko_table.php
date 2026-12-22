<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kurir_toko', function (Blueprint $table) {
            $table->id();
            $table->foreignId('toko_id')->constrained('toko')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->unique(['toko_id', 'user_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('kurir_toko'); }
};