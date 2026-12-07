<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
use App\Casts\SafeEncryptedFloat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ternak_id',
        'tanggal_jual',
        'kode_transaksi',
        'nama_pembeli',
        'no_hp_pembeli',
        'kategori_jual',
        'bobot_kg',
        'harga_jual',
        'biaya_operasional',
        'laba_bersih',
        'status_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_jual' => 'date',
            'nama_pembeli' => SafeEncrypted::class,
            'no_hp_pembeli' => SafeEncrypted::class,
            'bobot_kg' => 'float',
            'harga_jual' => SafeEncryptedFloat::class,
            'biaya_operasional' => SafeEncryptedFloat::class,
            'laba_bersih' => SafeEncryptedFloat::class,
            'catatan' => SafeEncrypted::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ternak(): BelongsTo
    {
        return $this->belongsTo(Ternak::class);
    }
}
