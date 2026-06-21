<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel transaksis.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();                          // Primary key
            $table->string('judul');               // Judul transaksi
            $table->integer('jumlah');             // Jumlah uang
            $table->enum('type', ['pemasukan', 'pengeluaran']); // Jenis transaksi
            $table->timestamps();                  // Kolom created_at dan updated_at
        });
    }

    /**
     * Rollback migrasi (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
