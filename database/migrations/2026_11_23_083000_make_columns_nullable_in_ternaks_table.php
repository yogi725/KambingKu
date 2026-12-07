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
        Schema::table('ternaks', function (Blueprint $table) {
            $table->string('jenis_ras')->nullable()->change();
            $table->decimal('bobot_kg', 6, 2)->nullable()->change();
            $table->string('kandang_pen')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ternaks', function (Blueprint $table) {
            $table->string('jenis_ras')->nullable(false)->change();
            $table->decimal('bobot_kg', 6, 2)->nullable(false)->default(25.00)->change();
            $table->string('kandang_pen')->nullable(false)->default('Pen A-1')->change();
        });
    }
};
