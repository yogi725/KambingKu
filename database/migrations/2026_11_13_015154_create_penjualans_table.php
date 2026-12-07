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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ternak_id')->nullable()->constrained('ternaks')->nullOnDelete();
            $table->date('tanggal_jual');
            $table->string('kode_transaksi')->unique(); // e.g. TRX-202611-001
            $table->string('nama_pembeli');
            $table->string('no_hp_pembeli')->nullable();
            $table->enum('kategori_jual', ['Qurban', 'Aqiqah', 'Bibit Unggul', 'Pedaging Konsumsi'])->default('Qurban');
            $table->decimal('bobot_kg', 6, 2)->nullable();
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('biaya_operasional', 12, 2)->default(0);
            $table->decimal('laba_bersih', 12, 2)->default(0);
            $table->enum('status_pembayaran', ['Lunas', 'DP (Uang Muka)', 'Menunggu Pembayaran'])->default('Lunas');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
