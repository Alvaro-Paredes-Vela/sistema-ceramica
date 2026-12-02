<?php

namespace Tests\Feature;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Services\Pago\Libelula\LibelulaClient;
use App\Services\Pago\Libelula\LibelulaException;
use App\Services\Pago\PagoTarjetaStrategy;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LibelulaPagoVerificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'libelula.appkey' => 'test-app-key',
            'libelula.base_url' => 'https://api.libelula.bo',
            'libelula.consulta_path' => '/rest/deuda/consultar_pagos',
            'libelula.timeout' => 10,
        ]);
    }

    public function test_consults_the_official_payment_endpoint_and_matches_transaction_id(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-12 10:11:12'));
        Http::fake([
            '*' => Http::response([
                'error' => 0,
                'datos' => [
                    ['id_transaccion' => 'another-payment', 'monto_pagado' => 25],
                    [
                        'id_transaccion' => 'transaction-123',
                        'monto_pagado' => 82.5,
                        'facturas' => [['url' => 'https://example.test/invoice']],
                    ],
                ],
            ]),
        ]);

        try {
            $pedido = $this->makePedido();
            $pago = (new LibelulaClient)->buscarPago($pedido);

            $this->assertSame([
                'monto_pagado' => 82.5,
                'factura_url' => 'https://example.test/invoice',
            ], $pago);

            Http::assertSent(fn (Request $request) => $request->method() === 'POST'
                && $request->url() === 'https://api.libelula.bo/rest/deuda/consultar_pagos'
                && $request->data() === [
                    'appkey' => 'test-app-key',
                    'fecha_inicial' => '2026-06-10 08:30:45',
                    'fecha_final' => '2026-06-12 06:11:12',
                ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_returns_null_when_transaction_is_not_in_successful_payments(): void
    {
        Http::fake([
            '*' => Http::response(['error' => 0, 'datos' => []]),
        ]);

        $this->assertNull((new LibelulaClient)->buscarPago($this->makePedido()));
    }

    public function test_throws_when_payment_list_has_an_unexpected_shape(): void
    {
        Http::fake([
            '*' => Http::response(['error' => 0, 'mensaje' => 'Consulta completada']),
        ]);

        $this->expectException(LibelulaException::class);

        (new LibelulaClient)->buscarPago($this->makePedido());
    }

    public function test_does_not_approve_a_matching_payment_without_a_valid_amount(): void
    {
        Http::fake([
            '*' => Http::response([
                'error' => 0,
                'datos' => [['id_transaccion' => 'transaction-123']],
            ]),
        ]);

        $pedido = $this->makePedido(withDetails: true);
        (new PagoTarjetaStrategy(new LibelulaClient))->verificar($pedido);

        $this->assertFalse($pedido->pagoAprobado);
    }

    public function test_approves_a_matching_payment_when_the_amount_covers_the_order(): void
    {
        Http::fake([
            '*' => Http::response([
                'error' => 0,
                'datos' => [[
                    'id_transaccion' => 'transaction-123',
                    'monto_pagado' => 100,
                ]],
            ]),
        ]);

        $pedido = $this->makePedido(withDetails: true);
        (new PagoTarjetaStrategy(new LibelulaClient))->verificar($pedido);

        $this->assertTrue($pedido->pagoAprobado);
    }

    public function test_does_not_approve_a_matching_payment_when_the_amount_is_insufficient(): void
    {
        Http::fake([
            '*' => Http::response([
                'error' => 0,
                'datos' => [[
                    'id_transaccion' => 'transaction-123',
                    'monto_pagado' => 99,
                ]],
            ]),
        ]);

        $pedido = $this->makePedido(withDetails: true);
        (new PagoTarjetaStrategy(new LibelulaClient))->verificar($pedido);

        $this->assertFalse($pedido->pagoAprobado);
    }

    private function makePedido(bool $withDetails = false): Pedido
    {
        $pedido = new class extends Pedido
        {
            public bool $pagoAprobado = false;

            public function aprobarPago(?int $idEmpleado = null): bool
            {
                $this->pagoAprobado = true;

                return true;
            }
        };
        $pedido->fill([
            'estado' => 'Pendiente',
            'libelula_id_transaccion' => 'transaction-123',
        ]);
        $pedido->setAttribute('id_pedido', 42);
        $pedido->created_at = Carbon::parse('2026-06-10 12:30:45');

        if ($withDetails) {
            $pedido->setRelation('detalles', collect([
                new DetallePedido(['cantidad_cajas' => 2, 'precio_caja' => 50]),
            ]));
        }

        return $pedido;
    }
}
