<?php

namespace App\Services\Pago;

use InvalidArgumentException;

/**
 * Context del patrón Strategy: entrega la estrategia que corresponde
 * al código de método de pago, según config/pagos.php.
 */
class PagoService
{
    /** @var array<string, PagoStrategy> */
    private array $estrategias = [];

    public function __construct()
    {
        foreach (config('pagos.metodos', []) as $clase) {
            $estrategia = app($clase);
            $this->estrategias[$estrategia->codigo()] = $estrategia;
        }
    }

    /** @return PagoStrategy[] */
    public function todas(): array
    {
        return array_values($this->estrategias);
    }

    /** @return string[] */
    public function codigos(): array
    {
        return array_keys($this->estrategias);
    }

    /**
     * Métodos que el personal confirma a mano SIN comprobante (efectivo).
     * La tarjeta no entra: la confirma la pasarela.
     */
    public function codigosCobroManual(): array
    {
        return array_keys(array_filter(
            $this->estrategias,
            fn(PagoStrategy $e) => !$e->requiereComprobante() && !$e->esAutomatico()
        ));
    }

    /** @return string[] */
    public function codigosAutomaticos(): array
    {
        return array_keys(array_filter(
            $this->estrategias,
            fn(PagoStrategy $e) => $e->esAutomatico()
        ));
    }

    public function obtener(?string $codigo): PagoStrategy
    {
        $codigo = $codigo ?: config('pagos.por_defecto', 'qr');

        return $this->estrategias[$codigo]
            ?? throw new InvalidArgumentException("Método de pago no soportado: {$codigo}");
    }
}
