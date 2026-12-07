<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kesehatans', function (Blueprint $table) {
            $table->string('status_kondisi', 50)->default('Sehat')->change();
        });

        DB::table('kesehatans')
            ->where('status_kondisi', 'Pulih/Sehat')
            ->update(['status_kondisi' => 'Sehat']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('kesehatans')
            ->where('status_kondisi', 'Sehat')
            ->update(['status_kondisi' => 'Pulih/Sehat']);

        Schema::table('kesehatans', function (Blueprint $table) {
            $table->enum('status_kondisi', ['Pulih/Sehat', 'Dalam Perawatan', 'Karantina'])->default('Pulih/Sehat')->change();
        });
    }
};
