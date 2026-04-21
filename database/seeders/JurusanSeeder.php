<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jurusan::create([
            'nama_jurusan' => 'Teknik Informatika',
            'akreditasi' => 'B'
        ]);

        Jurusan::create([
            'nama_jurusan' => 'Teknik Industri',
            'akreditasi' => 'B'
        ]);
    }
}
