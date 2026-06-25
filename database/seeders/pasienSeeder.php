<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $pasiens = [
            [
                'id_pasien' => 1,
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 123, Medan',
                'no_hp' => '081234567890',
            ],
            [
                'id_pasien' => 2,
                'nama_pasien' => 'Siti oioi',
                'alamat' => 'Jl. Sudirman No. 45, Jambi',
                'no_hp' => '082345678901',
            ],
            [
                'id_pasien' => 3,
                'nama_pasien' => 'Agus gusgus',
                'alamat' => 'Jl. Gatot Subroto No. 78, Sampang',
                'no_hp' => '083456789012',
            ],
        ];

        foreach ($pasiens as $pasien) {
            Pasien::create($pasien);
        }
    }
}
