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
        Schema::create('kesehatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ternak_id')->constrained('ternaks')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('kategori'); // Vaksinasi, Vitamin, Pengobatan, Pemeriksaan Rutin, Perawatan Kuku
            $table->string('diagnosa'); // e.g. Kembung (Bloat), Scabies, Vaksin Antraks, Injeksi B-Kompleks
            $table->string('obat_tindakan')->nullable(); // e.g. Albendazole 5ml, Minyak Nabati Hangat
            $table->string('status_kondisi', 50)->default('Sehat');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kesehatans');
    }
};
