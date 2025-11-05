<?php

namespace Database\Factories;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Factura>
 */
class FacturaFactory extends Factory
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
        //'cliente_id' => Cliente::factory(), // Relación
       // 'empleado_id' => Empleado::factory(),
        'cliente_id' => Cliente::inRandomOrder()->first()->id,
        'empleado_id' =>Empleado::inRandomOrder()->first()->id,
        'tipopago' => $this->faker->randomElement(['contado', 'crédito']),
        'saldopendiente' => $this->faker->randomFloat(2, 0, 999999999),
        'total' => $this->faker->randomFloat(2, 100, 1000000000),
        'estadoFactura' =>  '1',
        'registradopor' =>  '1',
        ];
    }
}
