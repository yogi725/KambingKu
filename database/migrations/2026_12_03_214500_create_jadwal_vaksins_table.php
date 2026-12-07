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
        Schema::create('jadwal_vaksins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ternak_id')->nullable()->constrained('ternaks')->cascadeOnDelete();
            $table->text('nama_vaksin');
            $table->date('tanggal_jadwal');
            $table->string('waktu_jadwal', 10)->nullable()->default('08:00');
            $table->text('dosis_catatan')->nullable();
            $table->string('status', 30)->default('Terjadwal'); // Terjadwal, Selesai, Dibatalkan
            $table->timestamp('notifikasi_h1_terkirim_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_vaksins');
    }
};
