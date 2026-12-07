<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ternaks', function (Blueprint $table) {
            $table->text('nama')->nullable()->default(null)->change();
            $table->text('kandang_pen')->nullable()->default(null)->change();
            $table->text('catatan')->nullable()->default(null)->change();
        });

        Schema::table('kesehatans', function (Blueprint $table) {
            $table->text('diagnosa')->nullable()->default(null)->change();
            $table->text('obat_tindakan')->nullable()->default(null)->change();
            $table->text('biaya')->nullable()->default(null)->change();
            $table->text('catatan')->nullable()->default(null)->change();
        });

        Schema::table('pakans', function (Blueprint $table) {
            $table->text('jenis_pakan')->nullable()->default(null)->change();
            $table->text('biaya')->nullable()->default(null)->change();
            $table->text('keterangan')->nullable()->default(null)->change();
        });

        Schema::table('penjualans', function (Blueprint $table) {
            $table->text('nama_pembeli')->nullable()->default(null)->change();
            $table->text('no_hp_pembeli')->nullable()->default(null)->change();
            $table->text('harga_jual')->nullable()->default(null)->change();
            $table->text('biaya_operasional')->nullable()->default(null)->change();
            $table->text('laba_bersih')->nullable()->default(null)->change();
            $table->text('catatan')->nullable()->default(null)->change();
        });

        // Enkripsi seluruh data plaintext yang sudah ada di database
        $this->encryptTableColumns('ternaks', ['nama', 'kandang_pen', 'catatan']);
        $this->encryptTableColumns('kesehatans', ['diagnosa', 'obat_tindakan', 'biaya', 'catatan'], ['biaya']);
        $this->encryptTableColumns('pakans', ['jenis_pakan', 'biaya', 'keterangan'], ['biaya']);
        $this->encryptTableColumns(
            'penjualans',
            ['nama_pembeli', 'no_hp_pembeli', 'harga_jual', 'biaya_operasional', 'laba_bersih', 'catatan'],
            ['harga_jual', 'biaya_operasional', 'laba_bersih']
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Dekripsi kembali jika rollback dilakukan agar data tetap terbaca
        $this->decryptTableColumns('ternaks', ['nama', 'kandang_pen', 'catatan']);
        $this->decryptTableColumns('kesehatans', ['diagnosa', 'obat_tindakan', 'biaya', 'catatan']);
        $this->decryptTableColumns('pakans', ['jenis_pakan', 'biaya', 'keterangan']);
        $this->decryptTableColumns('penjualans', ['nama_pembeli', 'no_hp_pembeli', 'harga_jual', 'biaya_operasional', 'laba_bersih', 'catatan']);
    }

    /**
     * @param  list<string>  $columns
     * @param  list<string>  $numericColumns
     */
    private function encryptTableColumns(string $table, array $columns, array $numericColumns = []): void
    {
        DB::table($table)->orderBy('id')->chunkById(100, function ($rows) use ($table, $columns, $numericColumns): void {
            foreach ($rows as $row) {
                $updates = [];
                foreach ($columns as $col) {
                    $val = $row->{$col};
                    if ($val === null || $val === '') {
                        if (in_array($col, $numericColumns, true)) {
                            $updates[$col] = Crypt::encryptString('0.00');
                        }
                        continue;
                    }

                    if ($this->isEncrypted((string) $val)) {
                        continue;
                    }

                    if (in_array($col, $numericColumns, true)) {
                        $val = number_format((float) $val, 2, '.', '');
                    }

                    $updates[$col] = Crypt::encryptString((string) $val);
                }

                if (! empty($updates)) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        });
    }

    /**
     * @param  list<string>  $columns
     */
    private function decryptTableColumns(string $table, array $columns): void
    {
        DB::table($table)->orderBy('id')->chunkById(100, function ($rows) use ($table, $columns): void {
            foreach ($rows as $row) {
                $updates = [];
                foreach ($columns as $col) {
                    $val = $row->{$col};
                    if ($val === null || $val === '') {
                        continue;
                    }

                    try {
                        $updates[$col] = Crypt::decryptString((string) $val);
                    } catch (DecryptException) {
                        // Biarkan apa adanya jika bukan payload terenkripsi
                    }
                }

                if (! empty($updates)) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }
};
