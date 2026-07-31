<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'gitar_id',
        'nama_pembeli',
        'jumlah',
        'total_harga',
    ];

    // Relasi: satu transaksi "milik" satu gitar
    public function gitar()
    {
        return $this->belongsTo(Gitar::class);
    }
}
