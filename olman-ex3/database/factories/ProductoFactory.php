<?php

namespace Database\Factories;

use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'id' => fake()->unique()->numerify('#############'),
            'codigo' => fake()->unique()->numerify('########'),
            'nombre' => fake()->name(),
            'precio' => fake()->randomFloat(2, 10, 1000),
            'stock' => fake()->randomDigitNotNull(),
        ];
    }
}