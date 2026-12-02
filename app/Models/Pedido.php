<?php

namespace App\Models;

use App\Services\Pago\PagoService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';

    protected $fillable = [
        'id_cliente',
        'id_empleado',
        'fecha_pedido',
        'area_m2',
        'total_pagar',
        'metodo_pago',
        'qr_image',
        'comprobante_image',
        'estado',
        'motivo_rechazo',
        'fecha_aprobacion',
        'libelula_id_transaccion',
        'libelula_url',
        'factura_url',
    ];

    protected $casts = [
        'fecha_pedido'     => 'datetime',
        'fecha_aprobacion' => 'datetime',
        'area_m2'          => 'decimal:2',
        'total_pagar'      => 'decimal:2',
    ];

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

    /** Nombre legible del método de pago: $pedido->metodo_pago_nombre */
    public function getMetodoPagoNombreAttribute(): string
    {
        try {
            return app(PagoService::class)->obtener($this->metodo_pago)->nombre();
        } catch (InvalidArgumentException) {
            return ucfirst((string) $this->metodo_pago);
        }
    }

    /**
     * Aprueba el pago y descuenta el stock, UNA sola vez.
     * Lo usan el personal (con su id) y la pasarela (sin empleado).
     * Devuelve false si el pedido ya no estaba pendiente.
     */
    public function aprobarPago(?int $idEmpleado = null): bool
    {
        return DB::transaction(function () use ($idEmpleado) {
            // Bloqueo de fila: si llegan a la vez el aviso de Libélula y el
            // cliente refrescando, solo uno descuenta el stock.
            $pedido = static::whereKey($this->getKey())->lockForUpdate()->with('detalles')->first();

            if (!$pedido || $pedido->estado !== 'Pendiente') {
                return false;
            }

            foreach ($pedido->detalles as $detalle) {
                $inventario = Inventario::firstOrCreate(['id_producto' => $detalle->id_producto]);
                $inventario->decrement('stock_actual', $detalle->cantidad_cajas);
                $inventario->increment('total_vendido', $detalle->cantidad_cajas);
                $inventario->ultima_actualizacion = now();
                $inventario->save();
            }

            $pedido->update([
                'estado'           => 'Aprobado',
                'id_empleado'      => $idEmpleado,
                'fecha_aprobacion' => now(),
            ]);

            return true;
        });
    }
}
