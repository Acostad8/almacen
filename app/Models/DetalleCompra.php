<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetalleCompra extends Model
{
    use HasFactory;
    protected $table = 'detallecompras';
    protected $primaryKey = 'id';
    protected $fillable = [
    'ordenCompra_id',
    'producto_id',
    'cantidad',
    'subtotal',
    'registradopor'
    ];

    public function ordenCompra()
    {
    return $this->belongsTo(OrdenCompra::class);
    }

    public function producto()
    {
    return $this->belongsTo(Producto::class);
    }

}
