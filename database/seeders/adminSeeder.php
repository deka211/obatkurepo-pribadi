<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'nama_admin' => 'Super Admin',
                'email_admin' => 'admin@obatku.com',
                'password_admin' => Hash::make('123'),
            ],
            [
                'nama_admin' => 'Alex',
                'email_admin' => 'alex@obatku.com',
                'password_admin' => Hash::make('123'),
            ],
            [
                'nama_admin' => 'Jane',
                'email_admin' => 'jane@obatku.com',
                'password_admin' => Hash::make('123'),
            ],
        ];

        foreach ($admins as $admin) {
            Admin::create($admin);
        }
    }
}


