<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->word(),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
            'proveedor_id' =>Proveedor::inRandomOrder()->first()->id,
            'precioCompra' => $this->faker->randomFloat(2, 100, 500),
            'precioVenta' => $this->faker->randomFloat(2, 600, 1000),
            'descripcion' => $this->faker->sentence(),
            'stock' => $this->faker->numberBetween(1, 100),
            'stockMinimo' => $this->faker->numberBetween(1, 100),
            'imagen' => $this->faker->imageUrl(),
            'estado' => '1',
            'registradoPor' => $this->faker->name(),
        ];
    }
}
