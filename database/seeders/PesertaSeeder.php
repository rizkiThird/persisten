<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PesertaSeeder extends Seeder
{

    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name'              => "PS $i",
                'email'             => "peserta@gmail.com",
                'no_hp'            => '0812345678' . $i,
                'password'          => Hash::make('pw_123'),
                'role'              => 'peserta',
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
            ]);
        }

        $this->command->info('5 Peserta baru berhasil ditambahkan tanpa perlu verifikasi email.');
    }
}
