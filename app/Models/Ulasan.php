<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_pesanan',
    'rating',
    'komentar',
    'tanggal',
])]
class Ulasan extends Model
{
    /**
     * @var string
     */
    protected $table = 'ulasan';

    /**
     * @var string
     */
    protected $primaryKey = 'id_ulasan';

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
            'rating' => 'integer',
            'tanggal' => 'datetime',
        ];
    }

    /**
     * Relasi ke pesanan yang dinilai.
     *
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
