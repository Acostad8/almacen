<?php

namespace Database\Factories;

use App\Models\DetalleCompra;
use App\Models\OrdenCompra;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class DetalleCompraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cantidad = $this->faker->numberBetween(1, 5);
        $precio = $this->faker->randomFloat(2, 100, 500);
        return [
            'ordenCompra_id' => OrdenCompra::inRandomOrder()->first()->id,
            'producto_id' =>Producto::inRandomOrder()->first()->id,  
            'cantidad' => $cantidad,
            'subtotal' => $cantidad * $precio,
            'registradopor' => $this->faker->name(),
        ];
    }
}
