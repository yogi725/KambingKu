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
        Schema::create('ternaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_ternak')->index(); // contoh: KB-001, RFID / Ear-Tag
            $table->string('nama')->nullable(); // contoh: Bima, Hercules
            $table->string('jenis_ras'); // Peranakan Etawa, Boer, Kambing Kacang, Saanen, Jawa Randu
            $table->enum('jenis_kelamin', ['Jantan', 'Betina'])->default('Jantan');
            $table->date('tanggal_lahir')->nullable();
            $table->integer('umur_bulan')->default(12);
            $table->decimal('bobot_kg', 6, 2)->default(25.00);
            $table->string('kandang_pen')->default('Pen A-1');
            $table->enum('status', ['Sehat', 'Sakit', 'Bunting', 'Karantina', 'Terjual'])->default('Sehat');
            $table->string('foto')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ternaks');
    }
};
