<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'barcode_toko',
        'nama_toko',
        'lat_toko',
        'lng_toko',
        'acc_toko',
        'lat_sales',
        'lng_sales',
        'acc_sales',
        'jarak_aktual',
        'threshold_efektif',
        'status',
    ];

    protected $casts = [
        'lat_toko'           => 'double',
        'lng_toko'           => 'double',
        'acc_toko'           => 'double',
        'lat_sales'          => 'double',
        'lng_sales'          => 'double',
        'acc_sales'          => 'double',
        'jarak_aktual'       => 'double',
        'threshold_efektif'  => 'double',
    ];

    public function toko(): BelongsTo
    {
        return $this->belongsTo(LokasiToko::class, 'barcode_toko', 'barcode');
    }
}
