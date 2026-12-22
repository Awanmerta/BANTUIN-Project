<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_pesanan',
    'jumlah',
    'komisi',
    'pendapatan_mitra',
    'status',
    'tanggal_bayar',
])]
class Pembayaran extends Model
{
    /**
     * @var string
     */
    protected $table = 'pembayaran';

    /**
     * @var string
     */
    protected $primaryKey = 'id_pembayaran';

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
            'jumlah' => 'decimal:2',
            'komisi' => 'decimal:2',
            'pendapatan_mitra' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    /**
     * Relasi ke pesanan yang dibayar.
     *
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
