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
        Schema::table('pakans', function (Blueprint $table) {
            $table->string('waktu_pakan', 30)->default('Pagi')->after('tanggal'); // Pagi, Siang, Sore, Malam
            $table->string('jam_pemberian', 10)->nullable()->default('07:00')->after('waktu_pakan');
            $table->string('status_pemberian', 30)->default('Terjadwal')->after('tipe_transaksi'); // Terjadwal, Sudah Diberikan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pakans', function (Blueprint $table) {
            $table->dropColumn(['waktu_pakan', 'jam_pemberian', 'status_pemberian']);
        });
    }
};
