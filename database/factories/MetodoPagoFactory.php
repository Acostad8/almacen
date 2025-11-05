<?php

namespace Database\Factories;

use App\Models\Metodopago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class MetodoPagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->randomElement(['efectivo', 'tarjeta','transferencia']),
            'descripcion' => $this->faker->sentence(),
            'estado' => '1',
            'registradoPor' => $this->faker->name(),
        ];
    }
}
