<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_matakuliah' => 'Pemrograman Web 1',
                'sks' => 3,
                'id_jurusan' => 1
            ],
            [
                'nama_matakuliah' => 'Sistem Mikrokontroler',
                'sks' => 3,
                'id_jurusan' => 1
            ],

            [
                'nama_matakuliah' => 'Pemograman Berbasis Objek 1',
                'sks' => 3,
                'id_jurusan' => 1
            ]
        ];
        foreach ($data as $mku) {
            Matakuliah::create($mku);
        }
    }
}
