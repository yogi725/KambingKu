<?php

namespace App\Models;

use App\Casts\SafeEncrypted;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalVaksin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'ternak_id',
        'nama_vaksin',
        'tanggal_jadwal',
        'waktu_jadwal',
        'dosis_catatan',
        'status',
        'notifikasi_h1_terkirim_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nama_vaksin' => SafeEncrypted::class,
            'dosis_catatan' => SafeEncrypted::class,
            'tanggal_jadwal' => 'date',
            'notifikasi_h1_terkirim_at' => 'datetime',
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
