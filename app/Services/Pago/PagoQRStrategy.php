<?php

namespace App\Services\Pago;

use App\Models\Pedido;

class PagoQRStrategy implements PagoStrategy
{
    public function codigo(): string
    {
        return 'qr';
    }
    public function nombre(): string
    {
        return 'QR de banca móvil';
    }
    public function descripcion(): string
    {
        return 'Escaneá el QR desde tu app del banco y subí el comprobante.';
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
        return ['qr_image' => config('pagos.qr.imagen')];
    }
    public function iniciar(Pedido $pedido): ?string
    {
        return null;
    }
    public function verificar(Pedido $pedido): void {}
    public function vista(): string
    {
        return 'Public.pagos.qr';
    }
    public function mensajeConfirmacion(): string
    {
        return '¡Pedido confirmado! Ahora depositá y subí tu comprobante.';
    }
}
