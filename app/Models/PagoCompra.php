<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PagoCompra extends Model
{
    use HasFactory;
 protected $table = 'pagoCompras';
 protected $primaryKey = 'id';
 protected $fillable = [
 'ordenCompra_id',
 'metodoPago_id',
 'fechaPago',
 'monto'
 ];

 public function ordenCompra()
 {
 return $this->belongsTo(OrdenCompra::class);
 }

 public function metodoPago()
 {
 return $this->belongsTo(MetodoPago::class);
 }

}
