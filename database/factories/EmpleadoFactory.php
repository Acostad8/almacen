<?php

namespace Database\Factories;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Empleado>
 */
class EmpleadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            'cargo' => $this->faker->randomElement(['Administrador', 'Cajero', 'Vendedor', 'Supervisor']),
            'numeroDocumento' => $this->faker-> unique()->numberBetween(1000000, 999999999),
            'salario' => $this->faker->randomFloat(2, 0, 999999999),
            'tipoContrato' => $this->faker->randomElement(['Fijo', 'Indefinido', 'Por servicios']),
            'fechaInicioContrato' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'fechaFinContrato' => $this->faker->dateTimeBetween('now', '+2 years'),
            'estado' => '1',
            'registradoPor' =>'1',
        ];
    }
}
