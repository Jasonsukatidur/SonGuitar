<?php

namespace App\Http\Controllers;

use App\Models\Gitar;
use Illuminate\Http\Request;

class GitarController extends Controller
{
    // GET /api/gitars -> tampilkan semua data
    public function index()
    {
        $gitars = Gitar::all();
        return response()->json($gitars);
    }

    // POST /api/gitars -> tambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'seri'   => 'required|string|max:255',
            'brand'  => 'required|string|max:255',
            'ukuran' => 'required|string|max:255',
            'harga'  => 'required|integer|min:0',
            'stok'   => 'required|integer|min:0',
            'gambar' => 'sometimes|nullable|string',
        ]);

        $gitar = Gitar::create($validated);

        return response()->json($gitar, 201);
    }

    // GET /api/gitars/{id} -> tampilkan satu data spesifik
    public function show(Gitar $gitar)
    {
        return response()->json($gitar);
    }

    // PUT/PATCH /api/gitars/{id} -> ubah data
    public function update(Request $request, Gitar $gitar)
    {
        $validated = $request->validate([
            'nama'   => 'sometimes|required|string|max:255',
            'seri'   => 'sometimes|required|string|max:255',
            'brand'  => 'sometimes|required|string|max:255',
            'ukuran' => 'sometimes|required|string|max:255',
            'harga'  => 'sometimes|required|integer|min:0',
            'stok'   => 'sometimes|required|integer|min:0',
            'gambar' => 'sometimes|nullable|string',
        ]);

        $gitar->update($validated);

        return response()->json($gitar);
    }


    // DELETE /api/gitars/{id} -> hapus data
    public function destroy(Gitar $gitar)
    {
        $gitar->delete();

        return response()->json(['message' => 'Gitar berhasil dihapus']);
    }
    // GET /api/gitars/{id}/riwayat -> lihat gitar + semua transaksinya + total terjual
public function riwayat(Gitar $gitar)
{
    $gitar->load('transaksis');
    $totalTerjual = $gitar->transaksis->sum('jumlah');

    return response()->json([
        'gitar' => $gitar,
        'total_terjual' => $totalTerjual,
        'riwayat_transaksi' => $gitar->transaksis,
    ]);
}
}
