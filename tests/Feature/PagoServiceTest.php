<?php

namespace Tests\Feature;

use App\Services\Pago\PagoEfectivoStrategy;
use App\Services\Pago\PagoQRStrategy;
use App\Services\Pago\PagoService;
use App\Services\Pago\PagoTarjetaStrategy;
use App\Services\Pago\PagoTransferenciaStrategy;
use Tests\TestCase;

class PagoServiceTest extends TestCase
{
    public function test_classifies_gateway_and_manual_payment_methods_separately(): void
    {
        config(['pagos.metodos' => [
            PagoTarjetaStrategy::class,
            PagoQRStrategy::class,
            PagoTransferenciaStrategy::class,
            PagoEfectivoStrategy::class,
        ]]);

        $pagos = app(PagoService::class);

        $this->assertSame(['tarjeta'], $pagos->codigosAutomaticos());
        $this->assertSame(['efectivo'], $pagos->codigosCobroManual());
    }
}
