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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_eksemplar')->constrained('eksemplar_buku', 'id_eksemplar')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_peminjam')->constrained('peminjam', 'id_peminjam')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status_transaksi', ['Dipinjam', 'Dikembalikan', 'Hilang/Ganti'])->default('Dipinjam')->index();
            $table->decimal('denda', 10, 2)->default(0);
            $table->text('keterangan_sanksi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
