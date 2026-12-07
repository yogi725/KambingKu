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
        Schema::create('pakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis_pakan'); // Rumput Odot, Silase Jagung, Konsentrat Protein, Ampas Tahu, dsb.
            $table->enum('kategori', ['Hijauan Segar', 'Konsentrat', 'Fermentasi / Silase', 'Suplemen & Mineral'])->default('Hijauan Segar');
            $table->decimal('jumlah_kg', 8, 2);
            $table->enum('tipe_transaksi', ['Pemberian Pakan Harian', 'Stok Masuk / Pembelian', 'Penyesuaian Stok'])->default('Pemberian Pakan Harian');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakans');
    }
};
