<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
use App\Casts\SafeEncryptedFloat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kesehatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ternak_id',
        'tanggal',
        'kategori',
        'diagnosa',
        'obat_tindakan',
        'status_kondisi',
        'biaya',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'diagnosa' => SafeEncrypted::class,
            'obat_tindakan' => SafeEncrypted::class,
            'biaya' => SafeEncryptedFloat::class,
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
