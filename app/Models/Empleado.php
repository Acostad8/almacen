<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'numeroDocumento',
        'cargo',
        'salario',
        'tipoContrato',
        'fechaInicioContrato',
        'fechaFinContrato',
        'estado',
        'registradoPor',
    ];

    // Un empleado puede tener muchas facturas
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'empleado_id');
    }
}

