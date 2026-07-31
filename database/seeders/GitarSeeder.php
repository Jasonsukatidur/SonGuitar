<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gitar;

class GitarSeeder extends Seeder
{
    public function run(): void
    {
        $gitars = [
            ['nama' => 'Stratocaster', 'seri' => 'American Professional II', 'brand' => 'Fender', 'ukuran' => 'Full Size', 'harga' => 25000000, 'stok' => 5],
            ['nama' => 'Les Paul Standard', 'seri' => '50s', 'brand' => 'Gibson', 'ukuran' => 'Full Size', 'harga' => 45000000, 'stok' => 3],
            ['nama' => 'F310', 'seri' => 'Folk Acoustic', 'brand' => 'Yamaha', 'ukuran' => 'Full Size', 'harga' => 2500000, 'stok' => 10],
            ['nama' => 'SG Standard', 'seri' => '60s', 'brand' => 'Gibson', 'ukuran' => 'Full Size', 'harga' => 40000000, 'stok' => 2],
            ['nama' => 'Telecaster', 'seri' => 'Player Series', 'brand' => 'Fender', 'ukuran' => 'Full Size', 'harga' => 15000000, 'stok' => 4],
            ['nama' => 'PRS SE Custom 24', 'seri' => 'SE', 'brand' => 'PRS', 'ukuran' => 'Full Size', 'harga' => 12000000, 'stok' => 6],
            ['nama' => 'GA-CE Mini', 'seri' => 'Compact Traveler', 'brand' => 'Cort', 'ukuran' => '3/4', 'harga' => 1800000, 'stok' => 8],
            ['nama' => 'Ibanez GRX70QA', 'seri' => 'Gio Series', 'brand' => 'Ibanez', 'ukuran' => 'Full Size', 'harga' => 3500000, 'stok' => 7],
            ['nama' => 'Baby Taylor', 'seri' => 'BT2', 'brand' => 'Taylor', 'ukuran' => '3/4', 'harga' => 8000000, 'stok' => 5],
            ['nama' => 'Classical C40', 'seri' => 'Classical', 'brand' => 'Yamaha', 'ukuran' => 'Full Size', 'harga' => 1500000, 'stok' => 12],
        ];

        foreach ($gitars as $gitar) {
            Gitar::create($gitar);
        }
    }
}
