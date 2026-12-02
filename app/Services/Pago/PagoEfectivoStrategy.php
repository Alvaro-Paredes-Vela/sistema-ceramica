<?php

namespace App\Services\Pago;

use App\Models\Pedido;

class PagoEfectivoStrategy implements PagoStrategy
{
    public function codigo(): string
    {
        return 'efectivo';
    }
    public function nombre(): string
    {
        return 'Efectivo en tienda';
    }
    public function descripcion(): string
    {
        return 'Pagá en nuestra tienda; el personal confirma tu pago.';
    }
    public function requiereComprobante(): bool
    {
        return false;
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
        return 'Public.pagos.efectivo';
    }
    public function mensajeConfirmacion(): string
    {
        return '¡Pedido confirmado! Acercate a la tienda para pagar en efectivo.';
    }
}
