<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Bos Imam Zainudin',
                'email'    => 'DreamTrips@gmail.com',           // HARUS SAMA: email untuk login akun 1
                'password' => env('SEED_USER1_PASSWORD'),       // HARUS SAMA: nama variabel di .env (hanya satu baris password)
            ],
            [
                'name'     => 'Shiddiq Saiful',
                'email'    => 'shiddiqsaiful7@gmail.com',       // HARUS SAMA: email untuk login akun 2
                'password' => env('SEED_USER2_PASSWORD'),       // HARUS SAMA: nama variabel di .env (hanya satu baris password)
            ],
        ];

        foreach ($users as $u) {   // diperbaiki: sebelumnya "for foreach"
            if (blank($u['password'])) {
                $this->command->warn("Password untuk {$u['email']} belum diisi di .env, dilewati.");
                continue;
            }

            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'              => $u['name'],
                    'password'          => Hash::make($u['password']),
                    'email_verified_at' => now(),   // supaya lolos middleware 'verified'
                ]
            );
        }
    }
}