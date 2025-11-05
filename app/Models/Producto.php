<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Producto extends Model
{
    use HasFactory;
    protected $table = 'productos';
    protected $primaryKey = 'id';
    protected $fillable = [
    'nombre',
    'descripcion',
    'precioCompra',
    'precioVenta',
    'stock',
    'stockMinimo',
    'estado',
    'imagen',
    'registradopor',
    'categoria_id',
    'proveedor_id',
        ];
    public function categoria()
        {
        return $this->belongsTo(Categoria::class);
        }
        public function Proveedor()
        {
        return $this->belongsTo(Proveedor::class);
        }
         // Relación con DetalleFactura (uno a muchos)
 public function detallefacturas()
 {
 return $this->hasMany(Detallefactura::class, 'producto_id');
 }

}
