<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Gitar;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // GET /api/transaksis -> tampilkan semua transaksi + detail gitarnya
    public function index()
    {
        $transaksis = Transaksi::with('gitar')->get();
        return response()->json($transaksis);
    }

    // POST /api/transaksis -> buat transaksi baru + VALIDASI STOK
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gitar_id'     => 'required|exists:gitars,id',
            'nama_pembeli' => 'required|string|max:255',
            'jumlah'       => 'required|integer|min:1',
        ]);

        $gitar = Gitar::findOrFail($validated['gitar_id']);

        // LOGIKA VALIDASI: cek stok cukup atau tidak
        if ($gitar->stok < $validated['jumlah']) {
            return response()->json([
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $gitar->stok,
            ], 422);
        }

        // Hitung total harga otomatis
        $totalHarga = $gitar->harga * $validated['jumlah'];

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'gitar_id'     => $gitar->id,
            'nama_pembeli' => $validated['nama_pembeli'],
            'jumlah'       => $validated['jumlah'],
            'total_harga'  => $totalHarga,
        ]);

        // Kurangi stok gitar setelah transaksi berhasil
        $gitar->decrement('stok', $validated['jumlah']);

        return response()->json($transaksi, 201);
    }

    // GET /api/transaksis/{id}
    public function show(Transaksi $transaksi)
    {
        return response()->json($transaksi->load('gitar'));
    }

    // DELETE /api/transaksis/{id}
    public function destroy(Transaksi $transaksi)
    {
        // Kembalikan stok gitar kalau transaksi dibatalkan
        $transaksi->gitar->increment('stok', $transaksi->jumlah);

        $transaksi->delete();

        return response()->json(['message' => 'Transaksi berhasil dibatalkan, stok dikembalikan']);
    }
}
