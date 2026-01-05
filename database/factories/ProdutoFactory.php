<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use function Symfony\Component\Clock\now;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'name' => fake()->name(),
            'description' => now(), // Você pode usar fake()->text() aqui para descrição
            'price' => fake()->numberBetween(0, 1000),
            'category' => fake()->randomElement(['eletronicos', 'roupas', 'alimentos', 'moveis', 'outros']), // Exemplo de lista
            'stock' => fake()->numberBetween(0, 1000)

        ];
    }

}
