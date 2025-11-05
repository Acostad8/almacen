<?php

namespace Database\Factories;

use App\Models\OrdenCompra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OrdenCompraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'fecha' => $this->faker->date(),
        'tipoPago' => $this->faker->randomElement(['efectivo', 'tarjeta','transferencia']),
        'saldoPendiente' => $this->faker->randomFloat(2, 0, 999999999),
        'total' => $this->faker->randomFloat(2, 100, 1000000000),
        'estadoCompras' =>  '1',
        'registradoPor' =>  '1',
        ];
    }
}
