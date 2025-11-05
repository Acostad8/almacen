<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

    class Factura extends Model
    {
    use HasFactory;
    protected $table = 'facturas';
    protected $primaryKey = 'id';
    protected $fillable = [
    'cliente_id',
    'empleado_id',
    'fecha',
    'total',
    'tipopago',
    'saldopendiente',
    'estadoFactura',
    'registradopor',
    
    ];
    public function cliente()
    {
    return $this->belongsTo(Cliente::class);
    }
        public function empleado()
    {
    return $this->belongsTo(Empleado::class);
    }
    // Relación con DetalleFactura (uno a muchos)
    public function detallefacturas()
    {
    return $this->hasMany(Detallefactura::class, 'factura_id');
    }

    }
