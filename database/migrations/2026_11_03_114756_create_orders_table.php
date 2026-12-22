<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Pemesan (Mahasiswa)
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null'); // Pengantar (Petugas)
            $table->integer('total_harga');
            $table->string('lokasi_pengantaran'); // Contoh: "Gedung Komputer Ruang 201"
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'diproses', 'diantar', 'selesai', 'dibatalkan'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};