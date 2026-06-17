<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Tarefa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //User::factory()->create([
      //      'name' => 'Test User',
       //     'email' => 'test@example.com',
      //  ]);

       Categoria::factory()->count(10)->create();
        Tarefa::factory()->count(10)->create();

        $compras =Categoria::factory()->create([
            'nome' => 'compras',
        ]);

          $compromissos =  Categoria::factory()->create([
            'nome' => 'compromissos',
        ]);
          $remedio = Categoria::factory()->create([
            'nome' => 'remedio',
        ]);
           $padrao = Categoria::factory()->create([
            'nome' => 'padrao',
        ]);


             Tarefa::factory()->create([
            'titulo' => 'entregar dever DW2',
            'descricao' => 'preciso entregar o dever de DW2 até sexta',
            'realizada' => false,
            'categoria_id' => $padrao->id,
        ]);
         Tarefa::factory()->create([
            'titulo' => 'visitar os avos',
            'descricao' => 'saudades dos meus avos',
            'realizada' => true,
            'categoria_id' => $compromissos->id,
        ]);
     
          Tarefa::factory()->create([
            'titulo' => 'buscar o PS5 PRO',
            'descricao' => 'buscar o PS5 PRO',
            'realizada' => true,
            'categoria_id' => $compras->id,
        ]);
          Tarefa::factory()->create([
            'titulo' => 'aspirina às 16:00',
            'descricao' => 'aspirina às 16:00',
            'realizada' => false,
            'categoria_id' => $remedio->id,
        ]);
    }
}
