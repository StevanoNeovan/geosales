<?php

namespace Database\Seeders;

use App\Models\LokasiToko;
use Illuminate\Database\Seeder;

class LokasiTokoSeeder extends Seeder
{
    public function run(): void
    {
        $toko = [
            [
                'barcode'   => 'TK000001',
                'nama_toko' => 'Toko Maju Jaya',
                'latitude'  => -7.257472,
                'longitude' => 112.752088,
                'accuracy'  => 15.0,
            ],
            [
                'barcode'   => 'TK000002',
                'nama_toko' => 'Warung Barokah',
                'latitude'  => -7.261834,
                'longitude' => 112.748320,
                'accuracy'  => 20.0,
            ],
            [
                'barcode'   => 'TK000003',
                'nama_toko' => 'Toko Sejahtera Abadi',
                'latitude'  => -7.254100,
                'longitude' => 112.755600,
                'accuracy'  => 25.0,
            ],
            [
                'barcode'   => 'TK000004',
                'nama_toko' => 'Minimarket Berkah',
                'latitude'  => -7.269500,
                'longitude' => 112.741200,
                'accuracy'  => 18.0,
            ],
            [
                'barcode'   => 'TK000005',
                'nama_toko' => 'Toko Sumber Rezeki',
                'latitude'  => -7.248900,
                'longitude' => 112.763400,
                'accuracy'  => 12.0,
            ],
        ];

        foreach ($toko as $t) {
            LokasiToko::updateOrCreate(['barcode' => $t['barcode']], $t);
        }
    }
}
