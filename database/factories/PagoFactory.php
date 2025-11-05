<?php

namespace Database\Factories;

use App\Models\Pago;
use App\Models\Factura;
use App\Models\MetodoPago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'factura_id' => Factura::inRandomOrder()->first()->id,
            'metodoPago_id' =>MetodoPago::inRandomOrder()->first()->id,  
        'fechaPago' => $this->faker->date(),
        'monto' => $this->faker->randomFloat(2, 50, 500),


        ];
    }
}
