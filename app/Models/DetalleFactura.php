<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetalleFactura extends Model
{

    use HasFactory;
    protected $table = 'detallefacturas';
    protected $primaryKey = 'id';
    protected $fillable = [
    'factura_id',
    'producto_id',
    'cantidad',
    'subtotal',
    'registradopor'
    ];
    public function factura()
    {
    return $this->belongsTo(Factura::class);
    }
    public function producto()
    {
    return $this->belongsTo(Producto::class);
    }
}
