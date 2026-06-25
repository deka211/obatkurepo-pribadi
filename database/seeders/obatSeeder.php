<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Obat;
use Carbon\Carbon;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            [
                'nama_obat' => 'Paracetamol 500mg',
                'stok' => 150,
                'harga' => 5000,
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(12),
                'status_kedaluarsa' => 'aktif',
            ],
            [
                'nama_obat' => 'Amoxicillin 500mg',
                'stok' => 80,
                'harga' => 15000,
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(10),
                'status_kedaluarsa' => 'aktif',
            ],
            [
                'nama_obat' => 'Vitamin C 1000mg',
                'stok' => 200,
                'harga' => 25000,
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(18),
                'status_kedaluarsa' => 'aktif',
            ],
            [
                'nama_obat' => 'Antasida',
                'stok' => 5,
                'harga' => 8000,
                'tanggal_kedaluarsa' => Carbon::now()->addDays(25),
                'status_kedaluarsa' => 'hampir_kadaluarsa',
            ],
            [
                'nama_obat' => 'Obat Batuk Sirup',
                'stok' => 50,
                'harga' => 18000,
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(8),
                'status_kedaluarsa' => 'aktif',
            ],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}
