<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\LokasiToko;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    /**
     * Threshold dasar jarak kunjungan (meter)
     */
    const THRESHOLD = 300;

    /**
     * Halaman utama kunjungan toko
     */
    public function index()
    {
        $riwayat = Kunjungan::orderByDesc('created_at')->take(20)->get();
        return view('kunjungan.index', compact('riwayat'));
    }

    /**
     * Proses verifikasi kunjungan sales
     * POST /kunjungan/verifikasi
     */
    public function verifikasi(Request $request)
    {
        $request->validate([
            'barcode_toko' => ['required', 'string', 'exists:lokasi_toko,barcode'],
            'lat_sales'    => ['required', 'numeric', 'between:-90,90'],
            'lng_sales'    => ['required', 'numeric', 'between:-180,180'],
            'acc_sales'    => ['required', 'numeric', 'min:0'],
        ], [
            'barcode_toko.required' => 'Barcode toko wajib diisi.',
            'barcode_toko.exists'   => 'Toko tidak ditemukan. Silakan scan ulang.',
            'lat_sales.required'    => 'Latitude posisi sales wajib diisi.',
            'lng_sales.required'    => 'Longitude posisi sales wajib diisi.',
            'acc_sales.required'    => 'Accuracy posisi sales wajib diisi.',
        ]);

        $toko = LokasiToko::findOrFail($request->barcode_toko);

        // Hitung jarak menggunakan formula Haversine
        $jarakAktual = $this->haversine(
            $toko->latitude,
            $toko->longitude,
            $request->lat_sales,
            $request->lng_sales
        );

        // Threshold efektif = threshold dasar + accuracy toko + accuracy sales
        $thresholdEfektif = self::THRESHOLD + $toko->accuracy + $request->acc_sales;

        $status = $jarakAktual <= $thresholdEfektif ? 'diterima' : 'ditolak';

        // Simpan log kunjungan
        $kunjungan = Kunjungan::create([
            'barcode_toko'      => $toko->barcode,
            'nama_toko'         => $toko->nama_toko,
            'lat_toko'          => $toko->latitude,
            'lng_toko'          => $toko->longitude,
            'acc_toko'          => $toko->accuracy,
            'lat_sales'         => $request->lat_sales,
            'lng_sales'         => $request->lng_sales,
            'acc_sales'         => $request->acc_sales,
            'jarak_aktual'      => round($jarakAktual, 2),
            'threshold_efektif' => round($thresholdEfektif, 2),
            'status'            => $status,
        ]);

        return response()->json([
            'status'             => $status,
            'nama_toko'          => $toko->nama_toko,
            'jarak_aktual'       => round($jarakAktual, 2),
            'threshold_dasar'    => self::THRESHOLD,
            'acc_toko'           => $toko->accuracy,
            'acc_sales'          => $request->acc_sales,
            'threshold_efektif'  => round($thresholdEfektif, 2),
            'kunjungan_id'       => $kunjungan->id,
            'waktu'              => $kunjungan->created_at->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Riwayat kunjungan (JSON untuk DataTable)
     */
    public function riwayat()
    {
        $data = Kunjungan::orderByDesc('created_at')->get()->map(function ($k) {
            return [
                'id'                 => $k->id,
                'waktu'              => $k->created_at->format('d/m/Y H:i:s'),
                'barcode_toko'       => $k->barcode_toko,
                'nama_toko'          => $k->nama_toko,
                'jarak_aktual'       => $k->jarak_aktual,
                'threshold_efektif'  => $k->threshold_efektif,
                'status'             => $k->status,
            ];
        });

        return response()->json($data);
    }

    /**
     * Formula Haversine — menghitung jarak dua koordinat dalam meter
     */
    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R     = 6371000; // jari-jari bumi dalam meter
        $dLat  = ($lat2 - $lat1) * M_PI / 180;
        $dLng  = ($lng2 - $lng1) * M_PI / 180;

        $a = sin($dLat / 2) ** 2
            + cos($lat1 * M_PI / 180) * cos($lat2 * M_PI / 180) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $R * $c;
    }
}
