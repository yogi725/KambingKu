<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
use App\Casts\SafeEncryptedFloat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pakan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_pakan',
        'jam_pemberian',
        'jenis_pakan',
        'kategori',
        'jumlah_kg',
        'tipe_transaksi',
        'status_pemberian',
        'biaya',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jenis_pakan' => SafeEncrypted::class,
            'jumlah_kg' => 'float',
            'biaya' => SafeEncryptedFloat::class,
            'keterangan' => SafeEncrypted::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
