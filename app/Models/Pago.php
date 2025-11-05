<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pago extends Model
{
    use HasFactory;
    protected $table = 'pagos';
    protected $primaryKey = 'id';
    protected $fillable = [
    'factura_id',
    'fechaPago',
    'monto',
    'metodopago_id'
    ];

    public function factura()
    {
    return $this->belongsTo(Factura::class);
    }

    public function metodoPago()
    {
    return $this->belongsTo(MetodoPago::class, 'metodopago_id');
    }
}
