<?php

namespace Database\Factories;


use App\Models\PagoCompra;
use App\Models\MetodoPago;
use App\Models\OrdenCompra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PagoCompraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ordenCompra_id' =>OrdenCompra::inRandomOrder()->first()->id,
            'metodoPago_id' =>MetodoPago::inRandomOrder()->first()->id,  
            'fechaPago' => $this->faker->date(),
            'monto' => $this->faker->randomFloat(2, 50000, 2000000),
        ];
    }
}
