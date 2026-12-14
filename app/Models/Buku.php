<?php

namespace App\Models;

use Database\Factories\BukuFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    /** @use HasFactory<BukuFactory> */
    use HasFactory;

    public const SUMBER_DANA = [
        'BOS Reguler',
        'BOS Kinerja',
        'APBD',
        'Hibah',
    ];

    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'judul',
        'pengarang',
        'kategori',
        'sumber_dana',
        'lokasi_rak_default',
    ];

    public function eksemplar(): HasMany
    {
        return $this->hasMany(EksemplarBuku::class, 'id_buku', 'id_buku');
    }
}
