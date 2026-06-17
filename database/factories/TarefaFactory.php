<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Tarefa;
use Illuminate\Database\Eloquent\Factories\Factory;

class TarefaFactory extends Factory
{
    protected $model = Tarefa::class;

    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'descricao' => $this->faker->paragraph(),
            'realizada' => $this->faker->boolean(),
            'categoria_id' => Categoria::factory(),
        ];
    }
}