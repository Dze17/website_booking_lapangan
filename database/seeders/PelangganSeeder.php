<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    
    public function run(): void
    {
        $pelanggan = [
            [
                'nama' => 'Andika Pratama',
                'email' => 'andika.pratama@gmail.com',
                'no_telepon' => '081234567891',
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@gmail.com',
                'no_telepon' => '081234567892',
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'no_telepon' => '081234567893',
            ],
            [
                'nama' => 'Rina Wulandari',
                'email' => 'rina.wulandari@gmail.com',
                'no_telepon' => '081234567894',
            ],
            [
                'nama' => 'Fajar Ramadhan',
                'email' => 'fajar.ramadhan@gmail.com',
                'no_telepon' => '081234567895',
            ],
        ];

        foreach ($pelanggan as $p) {
            User::updateOrCreate(
                ['email' => $p['email']],
                [
                    'nama' => $p['nama'],
                    'no_telepon' => $p['no_telepon'],
                    'password' => 'password123', // sama untuk semua akun dummy, biar gampang dites
                    'role' => 'pelanggan',
                ]
            );
        }
    }
}
