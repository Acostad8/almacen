<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrdenCompra;
use App\Models\PagoCompra;
use App\Models\MetodoPago;

class PagoCompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    PagoCompra::factory(20)->create();
    }
}
