<?php

namespace App\Services\Pago;

use App\Models\Pedido;

class PagoTransferenciaStrategy implements PagoStrategy
{
    public function codigo(): string
    {
        return 'transferencia';
    }
    public function nombre(): string
    {
        return 'Transferencia bancaria';
    }
    public function descripcion(): string
    {
        return 'Transferí a nuestra cuenta y subí el comprobante.';
    }
    public function requiereComprobante(): bool
    {
        return true;
    }
    public function esAutomatico(): bool
    {
        return false;
    }
    public function atributosPedido(): array
    {
        return [];
    }
    public function iniciar(Pedido $pedido): ?string
    {
        return null;
    }
    public function verificar(Pedido $pedido): void {}
    public function vista(): string
    {
        return 'public.pagos.transferencia';
    }
    public function mensajeConfirmacion(): string
    {
        return '¡Pedido confirmado! Hacé la transferencia y subí tu comprobante.';
    }
}
