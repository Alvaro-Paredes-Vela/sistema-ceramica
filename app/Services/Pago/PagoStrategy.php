<?php

namespace App\Services\Pago;

use App\Models\Pedido;

/**
 * Contrato común de todos los métodos de pago (patrón Strategy).
 * El controlador solo conoce esta interfaz, nunca una clase concreta.
 */
interface PagoStrategy
{
    public function codigo(): string;
    public function nombre(): string;
    public function descripcion(): string;

    /** ¿El cliente debe subir una imagen de comprobante? */
    public function requiereComprobante(): bool;

    /** ¿El pago se confirma solo vía una pasarela? (tarjeta) */
    public function esAutomatico(): bool;

    /** Atributos extra al crear el pedido (ej. qr_image). */
    public function atributosPedido(): array;

    /**
     * Inicia el pago. Devuelve una URL externa a la que redirigir al cliente
     * (pasarela) o null si el pago se resuelve dentro del sistema.
     *
     * @throws PagoException
     */
    public function iniciar(Pedido $pedido): ?string;

    /** Consulta al proveedor si ya se pagó y, de ser así, aprueba el pedido. */
    public function verificar(Pedido $pedido): void;

    public function vista(): string;
    public function mensajeConfirmacion(): string;
}
