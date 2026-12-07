<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanKontak extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'kategori',
        'pesan',
        'status',
        'balasan',
        'dibalas_oleh',
        'dibalas_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dibalas_at' => 'datetime',
        ];
    }

    /**
     * Admin yang membalas pesan kontak ini.
     */
    public function adminPenjawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibalas_oleh');
    }
}
