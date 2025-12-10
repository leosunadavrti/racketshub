<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Cria um utilizador de teste específico para que possamos fazer login
        $testUser = User::create([
            'name' => 'Utilizador de Teste',
            'email' => 'leosunada@vrti.com.br',
            'password' => Hash::make('1q2w3e4r'), // A senha será 'password'
            'email_verified_at' => now(),
        ]);

        // Cria um perfil para o nosso utilizador de teste
        $testUser->profile()->create([
            'bio' => 'Este é um perfil de teste gerado automaticamente.',
            'attributes' => [
                'peso' => '75kg',
                'altura' => '1.78m',
                'mao_dominante' => 'destro',
            ],
            'settings' => [
                'notificacoes_email' => true,
            ]
        ]);

        // Opcional: Cria mais 10 utilizadores aleatórios para popular a base de dados
        // User::factory(10)->create()->each(function ($user) {
        //     $user->profile()->create();
        // });
    }
}
