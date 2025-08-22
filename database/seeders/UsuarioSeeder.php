<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\models\User;

class UsuarioSeeder extends Seeder
{
    
    public function run(): void
    { 
        $dados=['name'=>"Bia", 'email'=>"anna.valderrama@unesp.br",'password'=>bcrypt("123")];
        User::create($dados);

    }
}
