<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';

    protected $fillable = [
        'id_cliente',
        'id_empleado',
        'area_m2',
        'total_pagar',
        'qr_image',
        'comprobante_image',
        'estado',
        'motivo_rechazo',
        'fecha_aprobacion',
    ];

    protected $casts = [
        'fecha_pedido' => 'datetime',
        'fecha_aprobacion' => 'datetime',
        'area_m2' => 'decimal:2',
        'total_pagar' => 'decimal:2',
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'id_pedido', 'id_pedido');
    }
}
