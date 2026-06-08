<?php

namespace App\Http\Controllers;

use App\Models\LokasiToko;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TokoController extends Controller
{
    /**
     * Daftar semua toko
     */
    public function index()
    {
        $tokoList = LokasiToko::orderBy('nama_toko')->get();
        return view('toko.index', compact('tokoList'));
    }

    /**
     * Simpan toko baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'barcode'   => ['required', 'string', 'size:8', 'unique:lokasi_toko,barcode'],
            'nama_toko' => ['required', 'string', 'max:50'],
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy'  => ['required', 'numeric', 'min:0'],
        ], [
            'barcode.required'   => 'Barcode wajib diisi.',
            'barcode.size'       => 'Barcode harus tepat 8 karakter.',
            'barcode.unique'     => 'Barcode sudah terdaftar.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'latitude.required'  => 'Latitude wajib diisi.',
            'longitude.required' => 'Longitude wajib diisi.',
            'accuracy.required'  => 'Accuracy wajib diisi.',
        ]);

        LokasiToko::create([
            'barcode'   => strtoupper($request->barcode),
            'nama_toko' => $request->nama_toko,
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy'  => $request->accuracy,
        ]);

        return redirect()->route('toko.index')
            ->with('success', 'Toko "' . $request->nama_toko . '" berhasil ditambahkan.');
    }

    /**
     * Update titik awal toko (latitude, longitude, accuracy)
     */
    public function updateTitikAwal(Request $request, string $barcode)
    {
        $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy'  => ['required', 'numeric', 'min:0'],
        ]);

        $toko = LokasiToko::findOrFail($barcode);
        $toko->update([
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy'  => $request->accuracy,
        ]);

        return back()->with('success', 'Titik awal toko "' . $toko->nama_toko . '" berhasil diperbarui.');
    }

    /**
     * Hapus toko
     */
    public function destroy(string $barcode)
    {
        $toko = LokasiToko::findOrFail($barcode);
        $nama = $toko->nama_toko;
        $toko->delete();

        return redirect()->route('toko.index')
            ->with('success', 'Toko "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Halaman cetak barcode untuk toko tertentu
     */
    public function cetakBarcode(string $barcode)
    {
        $toko = LokasiToko::findOrFail($barcode);
        return view('toko.cetak-barcode', compact('toko'));
    }

    /**
     * API: ambil data toko berdasarkan barcode (untuk AJAX scan)
     */
    public function apiGetByBarcode(string $barcode)
    {
        $toko = LokasiToko::find(strtoupper($barcode));

        if (!$toko) {
            return response()->json(['found' => false, 'message' => 'Barcode tidak ditemukan.'], 404);
        }

        return response()->json([
            'found'     => true,
            'barcode'   => $toko->barcode,
            'nama_toko' => $toko->nama_toko,
            'latitude'  => $toko->latitude,
            'longitude' => $toko->longitude,
            'accuracy'  => $toko->accuracy,
        ]);
    }
}
