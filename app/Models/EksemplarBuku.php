<?php

namespace App\Models;

use Database\Factories\EksemplarBukuFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EksemplarBuku extends Model
{
    /** @use HasFactory<EksemplarBukuFactory> */
    use HasFactory;

    protected $table = 'eksemplar_buku';

    protected $primaryKey = 'id_eksemplar';

    protected $fillable = [
        'id_buku',
        'kode_inventaris',
        'lokasi_rak',
        'kondisi_fisik',
        'status_sirkulasi',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_eksemplar', 'id_eksemplar');
    }
}
