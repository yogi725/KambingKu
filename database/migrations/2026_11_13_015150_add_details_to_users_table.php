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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('peternak')->after('email'); // 'admin' atau 'peternak'
            $table->string('nama_peternakan')->nullable()->after('role');
            $table->string('no_hp')->nullable()->after('nama_peternakan');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->string('status_akun')->default('aktif')->after('alamat'); // 'aktif', 'nonaktif'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nama_peternakan', 'no_hp', 'alamat', 'status_akun']);
        });
    }
};
