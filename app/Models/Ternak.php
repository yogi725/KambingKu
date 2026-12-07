<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ternak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_ternak',
        'nama',
        'jenis_ras',
        'jenis_kelamin',
        'tanggal_lahir',
        'umur_bulan',
        'bobot_kg',
        'kandang_pen',
        'status',
        'foto',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nama' => SafeEncrypted::class,
            'kandang_pen' => SafeEncrypted::class,
            'catatan' => SafeEncrypted::class,
            'tanggal_lahir' => 'date',
            'bobot_kg' => 'float',
            'umur_bulan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kesehatans(): HasMany
    {
        return $this->hasMany(Kesehatan::class);
    }

    public function penjualans(): HasMany
    {
        return $this->hasMany(Penjualan::class);
    }

    /**
     * Generate kode ternak acak yang dijamin unik dan belum terdaftar di database.
     */
    public static function generateUniqueKode(string $prefix = 'KB-'): string
    {
        do {
            $randomNumber = random_int(1000, 9999);
            $kode = $prefix . $randomNumber;
        } while (static::where('kode_ternak', $kode)->exists());

        return $kode;
    }
}
