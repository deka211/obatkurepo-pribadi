<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Delivery;
use App\Models\DetailDelivery;
use Carbon\Carbon;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {

        $delivery1 = Delivery::create([
            'id_admin' => 1,
            'id_pasien' => 1,
            'tanggal_pengiriman' => Carbon::now()->subDays(10),
            'status_pengiriman' => 'selesai',
        ]);

        DetailDelivery::create([
            'id_delivery' => $delivery1->id_delivery,
            'id_obat' => 1, // Paracetamol
            'jumlah' => 10,
        ]);

        DetailDelivery::create([
            'id_delivery' => $delivery1->id_delivery,
            'id_obat' => 3, // Vitamin C
            'jumlah' => 5,
        ]);

        $delivery2 = Delivery::create([
            'id_admin' => 2,
            'id_pasien' => 2,
            'tanggal_pengiriman' => Carbon::now()->subDays(2),
            'status_pengiriman' => 'dikirim',
        ]);

        DetailDelivery::create([
            'id_delivery' => $delivery2->id_delivery,
            'id_obat' => 4, // Tramadol
            'jumlah' => 3,
        ]);

        $delivery3 = Delivery::create([
            'id_admin' => 1,
            'id_pasien' => 3,
            'tanggal_pengiriman' => Carbon::now(),
            'status_pengiriman' => 'diproses',
        ]);

        DetailDelivery::create([
            'id_delivery' => $delivery3->id_delivery,
            'id_obat' => 5, // Obat Flu
            'jumlah' => 8,
        ]);

    }
}
