<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuário admin padrão
        User::updateOrCreate(
            ['email' => 'admin@teste.com'], // critério de busca
            [
                'name' => 'Administrador',
                'password' => Hash::make('willker123'),
            ]
        );
    }
}
