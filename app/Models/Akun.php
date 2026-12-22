<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['nama', 'email', 'password', 'no_hp', 'peran'])]
#[Hidden(['password'])]
class Akun extends Authenticatable
{
    /**
     * @var string
     */
    protected $table = 'akun';

    /**
     * @var string
     */
    protected $primaryKey = 'id_akun';

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * Nonaktifkan remember_token karena kolom tersebut tidak ada pada tabel akun.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi satu ke satu: akun memiliki satu data teknisi.
     *
     * @return HasOne<Teknisi, $this>
     */
    public function teknisi(): HasOne
    {
        return $this->hasOne(Teknisi::class, 'id_akun', 'id_akun');
    }

    /**
     * Relasi satu ke banyak: akun membuat banyak pesanan.
     *
     * @return HasMany<Pesanan, $this>
     */
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_akun', 'id_akun');
    }
}
