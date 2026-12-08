<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'userupla@example.com'],
            [
                'name' => 'userupla',
                'password' => Hash::make('upla123'),
            ]
        );

        $this->command->info('Usuario userupla creado correctamente.');
    }
}