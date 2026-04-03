<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MinatBakatSeeder extends Seeder
{

    public function run()
    {
        $soal = [
            ['pertanyaan' => 'Saya suka menganalisis data dan angka.', 'kategori' => 'Investigative'],
            ['pertanyaan' => 'Saya senang menggambar atau mendesain sesuatu.', 'kategori' => 'Artistic'],
            ['pertanyaan' => 'Saya suka memimpin tim dalam sebuah proyek.', 'kategori' => 'Enterprising'],
        ];
        foreach ($soal as $s) {
            \App\Models\MinatBakat::create($s);
        }
    }
}
