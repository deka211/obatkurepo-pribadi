<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Promo;
use Carbon\Carbon;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'id_promo' => 1,
                'judul_promo' => 'Diskon Pembelian Obat',
                'deskripsi' => 'Dapatkan diskon hingga 50% untuk pembelian obat diatas 500rb! Promo terbatas.',
                'tanggal_mulai' => Carbon::now()->subDays(10),
                'tanggal_selesai' => Carbon::now()->addDays(20),
            ],
            [
                'id_promo' => 2,
                'judul_promo' => 'Gratis Ongkir',
                'deskripsi' => 'Nikmati gratis ongkir untuk pembelian minimal Rp 100.000! promo terbatas.',
                'tanggal_mulai' => Carbon::now()->subDays(5),
                'tanggal_selesai' => Carbon::now()->addDays(25),
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}