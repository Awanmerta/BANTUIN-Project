<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_kategori', 'tarif_acuan', 'aktif'])]
class Kategori extends Model
{
    /**
     * @var string
     */
    protected $table = 'kategori';

    /**
     * @var string
     */
    protected $primaryKey = 'id_kategori';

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
            'tarif_acuan' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Relasi satu ke banyak: kategori mengelompokkan banyak teknisi.
     *
     * @return HasMany<Teknisi, $this>
     */
    public function teknisi(): HasMany
    {
        return $this->hasMany(Teknisi::class, 'id_kategori', 'id_kategori');
    }
}
