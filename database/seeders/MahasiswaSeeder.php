<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;


class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nim' => '23552011207',
                'nama' => 'Perdi Ruhiyat',
                'email' => 'perdiruhiyat@mhs.siakad.ac.id',
                'id_jurusan' => '1'
            ],
            [
                'nim' => '23552011208',
                'nama' => 'Wendi Rahmawan',
                'email' => 'wendirahmawan@mhs.siakad.ac.id',
                'id_jurusan' => '1'
            ],
        ];

        foreach ($data as $mhs) {
            Mahasiswa::create($mhs);
        }
    }
}
