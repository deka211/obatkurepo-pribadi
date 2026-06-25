<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keluhan;
use Carbon\Carbon;

class KeluhanSeeder extends Seeder
{
    public function run(): void
    {
        $keluhans = [
            [
                'id_pasien' => 1,
                'isi_keluhan' => 'Pengiriman obat saya terlambat 2 menit dari jadwal yang dijanjikan.',
                'tanggal_keluhan' => Carbon::now()->subDays(8),
                'status_tanggapan' => 'selesai',
            ],
            [
                'id_pasien' => 2,
                'isi_keluhan' => 'Obat yang diterima tidak sesuai dengan pesanan. Saya pesan Tramadol tapi dikasihnya Paracetamol.',
                'tanggal_keluhan' => Carbon::now()->subDays(3),
                'status_tanggapan' => 'belum_ditanggapi',
            ],
            [
                'id_pasien' => 3,
                'isi_keluhan' => 'Kemasan obat rusak saat sampai. Mohon diperbaiki lagi.',
                'tanggal_keluhan' => Carbon::now()->subDays(1),
                'status_tanggapan' => 'belum_ditanggapi',
            ],

        ];

        foreach ($keluhans as $keluhan) {
            Keluhan::create($keluhan);
        }
    }
}
