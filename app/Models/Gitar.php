<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gitar extends Model
{
    public function transaksis()
{
    return $this->hasMany(Transaksi::class);
}
    use HasFactory;


    protected $fillable = [
        'nama',
        'seri',
        'brand',
        'ukuran',
        'harga',
        'stok',
        'gambar'
    ];
}
