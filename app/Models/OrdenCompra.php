<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenCompra extends Model
{
    use HasFactory;
    protected $table = 'ordencompras';
    protected $primaryKey = 'id';
    protected $fillable = [
    'fecha',
    'total',
    'saldoPendiente',
    'estadoCompras',
    'tipoPago',
    'registradoPor'
    ];

    public function detalleCompra()
    {
    return $this->hasMany(DetalleCompras::class, 'ordenCompra_id');
    }

    public function pagoCompra()
    {
    return $this->hasMany(pagoCompras::class, 'ordenCompra_id');
    }

}
