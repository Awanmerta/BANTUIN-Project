<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'id_akun',
    'id_kategori',
    'keahlian',
    'tarif',
    'lokasi',
    'ketersediaan',
    'dokumen',
    'video_portofolio',
    'status_verifikasi',
])]
class Teknisi extends Model
{
    /**
     * @var string
     */
    protected $table = 'teknisi';

    /**
     * @var string
     */
    protected $primaryKey = 'id_teknisi';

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
            'tarif' => 'decimal:2',
        ];
    }

    /**
     * Relasi milik satu akun.
     *
     * @return BelongsTo<Akun, $this>
     */
    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    /**
     * Relasi milik satu kategori.
     *
     * @return BelongsTo<Kategori, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Relasi satu ke banyak: teknisi menerima banyak pesanan.
     *
     * @return HasMany<Pesanan, $this>
     */
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_teknisi', 'id_teknisi');
    }

    /**
     * Relasi ulasan melalui tabel pesanan untuk agregasi rating dan jumlah ulasan.
     *
     * @return HasManyThrough<Ulasan, Pesanan, $this>
     */
    public function ulasan(): HasManyThrough
    {
        return $this->hasManyThrough(
            Ulasan::class,
            Pesanan::class,
            'id_teknisi',
            'id_pesanan',
            'id_teknisi',
            'id_pesanan'
        );
    }

    /**
     * Scope untuk hanya menampilkan teknisi yang telah diverifikasi admin.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    /**
     * Memeriksa apakah mitra sudah disetujui oleh admin.
     */
    public function isTerverifikasi(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }
}
