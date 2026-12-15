<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KaprodiSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kaprodi@sista.com'],
            [
                'name' => 'I Made Wirawan, M.Kom.',
                'nip' => '197905102005011003',
                'role' => 'kaprodi',
                'password' => Hash::make('kaprodi12345'),
            ]
        );
    }
}
