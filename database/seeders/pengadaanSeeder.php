<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengadaan;
use App\Models\DetailPengadaan;
use App\Models\Obat;
use Carbon\Carbon;

class PengadaanSeeder extends Seeder
{
    public function run(): void
    {

        $obat1 = Obat::where('nama_obat', 'Paracetamol 500mg')->first();
        $obat2 = Obat::where('nama_obat', 'Amoxicillin 500mg')->first();
        $obat3 = Obat::where('nama_obat', 'Vitamin C 1000mg')->first();
        $obat4 = Obat::where('nama_obat', 'Obat Batuk Sirup')->first();
        $obat5 = Obat::where('nama_obat', 'Antasida')->first();

        $pengadaan1 = Pengadaan::create([
            'id_admin' => 1,
            'tanggal_pengadaan' => Carbon::now()->subDays(30),
            'total_biaya' => 1250000,
        ]);

        if ($obat1) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan1->id_pengadaan,
                'id_obat' => $obat1->id_obat,
                'jumlah' => 100,
                'harga_satuan' => 5000,
                'harga' => 500000,
                'tanggal_masuk' => Carbon::now()->subDays(30),
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(12),
            ]);
        }

        if ($obat2) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan1->id_pengadaan,
                'id_obat' => $obat2->id_obat,
                'jumlah' => 50,
                'harga_satuan' => 15000,
                'harga' => 750000,
                'tanggal_masuk' => Carbon::now()->subDays(30),
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(10),
            ]);
        }

        $pengadaan2 = Pengadaan::create([
            'id_admin' => 1,
            'tanggal_pengadaan' => Carbon::now()->subDays(15),
            'total_biaya' => 3460000,
        ]);

        if ($obat3) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan2->id_pengadaan,
                'id_obat' => $obat3->id_obat,
                'jumlah' => 100,
                'harga_satuan' => 25000,
                'harga' => 2500000,
                'tanggal_masuk' => Carbon::now()->subDays(15),
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(18),
            ]);
        }

        if ($obat4) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan2->id_pengadaan,
                'id_obat' => $obat4->id_obat,
                'jumlah' => 50,
                'harga_satuan' => 18000,
                'harga' => 900000,
                'tanggal_masuk' => Carbon::now()->subDays(15),
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(8),
            ]);
        }

        $pengadaan3 = Pengadaan::create([
            'id_admin' => 1,
            'tanggal_pengadaan' => Carbon::now()->subDays(5),
            'total_biaya' => 1200000,
        ]);

        if ($obat3) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan3->id_pengadaan,
                'id_obat' => $obat3->id_obat,
                'jumlah' => 30,
                'harga_satuan' => 25000,
                'harga' => 750000,
                'tanggal_masuk' => Carbon::now()->subDays(5),
                'tanggal_kedaluarsa' => Carbon::now()->addMonths(18),
            ]);
        }

        if ($obat5) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan3->id_pengadaan,
                'id_obat' => $obat5->id_obat,
                'jumlah' => 50,
                'harga_satuan' => 8000,
                'harga' => 400000,
                'tanggal_masuk' => Carbon::now()->subDays(5),
                'tanggal_kedaluarsa' => Carbon::now()->addDays(25),
            ]);
        }
    }
}