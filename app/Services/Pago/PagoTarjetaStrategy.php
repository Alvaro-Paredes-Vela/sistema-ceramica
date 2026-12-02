<?php

namespace App\Services\Pago;

use App\Models\Pedido;
use App\Services\Pago\Libelula\LibelulaClient;
use App\Services\Pago\Libelula\LibelulaException;
use Illuminate\Support\Facades\Log;

/**
 * Pago con tarjeta (Visa / Mastercard) mediante la pasarela Libélula.
 * El cliente paga en el sitio de Libélula; este sistema nunca ve los datos de la tarjeta.
 */
class PagoTarjetaStrategy implements PagoStrategy
{
    public function __construct(private LibelulaClient $libelula) {}

    public function codigo(): string
    {
        return 'tarjeta';
    }
    public function nombre(): string
    {
        return 'Pago en línea (tarjeta, QR o Tigo Money)';
    }
    public function descripcion(): string
    {
        return 'Pagá en la pasarela segura de Libélula con tarjeta, QR-SIMPLE o Tigo Money. Se confirma automáticamente.';
    }
    public function requiereComprobante(): bool
    {
        return false;
    }
    public function esAutomatico(): bool
    {
        return true;
    }
    public function atributosPedido(): array
    {
        return [];
    }
    public function vista(): string
    {
        return 'Public.pagos.tarjeta';
    }
    public function mensajeConfirmacion(): string
    {
        return '¡Pedido confirmado! Te llevamos a la pasarela de pago.';
    }

    public function iniciar(Pedido $pedido): ?string
    {
        // Si ya hay un cobro registrado, se reutiliza el mismo enlace.
        if ($pedido->libelula_url && $pedido->libelula_id_transaccion) {
            return $pedido->libelula_url;
        }

        $pedido->loadMissing('cliente', 'detalles.producto');
        $cobro = $this->libelula->registrarDeuda($pedido);

        $pedido->update([
            'libelula_id_transaccion' => $cobro['id_transaccion'],
            'libelula_url'            => $cobro['url_pasarela_pagos'],
        ]);

        return $cobro['url_pasarela_pagos'];
    }

    public function verificar(Pedido $pedido): void
    {
        if ($pedido->estado !== 'Pendiente' || !$pedido->libelula_id_transaccion) {
            return;
        }

        try {
            $pago = $this->libelula->buscarPago($pedido);
        } catch (LibelulaException $e) {
            Log::warning("Libélula: no se pudo verificar el pedido {$pedido->id_pedido}: " . $e->getMessage());
            return;
        }

        if (!$pago) {
            return; // todavía no está pagado
        }

        // Nunca se aprueba si lo pagado es menos que lo que vale el pedido.
        $pedido->loadMissing('detalles');
        $esperado = $this->libelula->montoEsperado($pedido);
        if (!isset($pago['monto_pagado']) || !is_numeric($pago['monto_pagado'])) {
            Log::warning("Libélula: el pago del pedido {$pedido->id_pedido} no incluye un monto válido. No se aprueba.");
            return;
        }

        $pagado = (float) $pago['monto_pagado'];
        if ((float) $pagado + 0.01 < $esperado) {
            Log::warning("Libélula: pedido {$pedido->id_pedido} pagado Bs {$pagado}, se esperaban Bs {$esperado}. No se aprueba.");
            return;
        }

        if (!empty($pago['factura_url'])) {
            $pedido->update(['factura_url' => $pago['factura_url']]);
        }

        $pedido->aprobarPago(null); // aprobación automática, sin empleado
    }
}
