<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'id_akun',
    'id_teknisi',
    'jadwal',
    'alamat',
    'total_tarif',
    'status',
    'bukti',
])]
class Pesanan extends Model
{
    /**
     * @var string
     */
    protected $table = 'pesanan';

    /**
     * @var string
     */
    protected $primaryKey = 'id_pesanan';

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jadwal' => 'datetime',
            'total_tarif' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke akun pemesan.
     *
     * @return BelongsTo<Akun, $this>
     */
    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    /**
     * Relasi ke teknisi penerima pesanan.
     *
     * @return BelongsTo<Teknisi, $this>
     */
    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'id_teknisi', 'id_teknisi');
    }

    /**
     * Relasi satu ke satu: pesanan dibayar oleh satu pembayaran.
     *
     * @return HasOne<Pembayaran, $this>
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * Relasi satu ke satu: pesanan dinilai oleh satu ulasan.
     *
     * @return HasOne<Ulasan, $this>
     */
    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'id_pesanan', 'id_pesanan');
    }
}
