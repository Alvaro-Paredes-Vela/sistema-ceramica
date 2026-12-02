<?php

namespace App\Services\Pago\Libelula;

use App\Models\Pedido;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Cliente de la API REST de Libélula.
 *  - registrarDeuda: crea el cobro y devuelve la URL de la pasarela.
 *  - buscarPago:     consulta si el cobro ya fue pagado.
 */
class LibelulaClient
{
    /** Monto que Libélula debe cobrar, calculado desde los detalles guardados. */
    public function montoEsperado(Pedido $pedido): float
    {
        $total = 0.0;
        foreach ($pedido->detalles as $d) {
            $total += (int) $d->cantidad_cajas * (float) $d->precio_caja;
        }

        return round($total, 2);
    }

    /** Arma el JSON de REGISTRAR DEUDA. */
    public function construirPayload(Pedido $pedido): array
    {
        $appkey = config('libelula.appkey');
        if (!$appkey) {
            throw new LibelulaException('Falta LIBELULA_APPKEY en el archivo .env');
        }

        $cliente = $pedido->cliente;
        $email = $cliente->email ?? $cliente->correo ?? config('libelula.email_por_defecto');
        if (!$email) {
            throw new LibelulaException('El cliente no tiene correo registrado y no hay LIBELULA_EMAIL_DEFECTO');
        }

        $lineas = [];
        foreach ($pedido->detalles as $d) {
            $p = $d->producto;
            $lineas[] = [
                'concepto'        => "{$p->nombre} (caja de {$p->piezas_por_caja} piezas)",
                'cantidad'        => (int) $d->cantidad_cajas,
                'costo_unitario'  => (float) $d->precio_caja,
                'codigo_producto' => (string) $p->id_producto,
            ];
        }

        $identificador = 'pedido-' . $pedido->id_pedido . '-' . bin2hex(random_bytes(4));

        $payload = [
            'appkey'               => $appkey,
            'email_cliente'        => $email,
            'identificador'        => $identificador,
            'identificador_deuda'  => $identificador,
            'descripcion'          => "Pedido #{$pedido->id_pedido} - Tu Hogar Cerámica",
            'nombre_cliente'       => (string) $cliente->nombre,
            'apellido_cliente'     => trim(($cliente->paterno ?? '') . ' ' . ($cliente->materno ?? '')),
            'url_retorno'          => route('pedido.espera', $pedido->id_pedido),
            'lineas_detalle_deuda' => $lineas,
            'lineas_metadatos'     => [
                ['nombre' => 'Pedido', 'dato' => (string) $pedido->id_pedido],
                ['nombre' => 'Area',   'dato' => $pedido->area_m2 . ' m2'],
            ],
        ];

        $callback = config('libelula.callback_url') ?: route('libelula.callback');
        if ($this->esUrlPublica($callback)) {
            $payload['callback_url'] = $callback;
        }

        return $payload;
    }

    /**
     * @return array{id_transaccion:string, url_pasarela_pagos:string}
     * @throws LibelulaException
     */
    public function registrarDeuda(Pedido $pedido): array
    {
        $respuesta = $this->post('/rest/deuda/registrar', $this->construirPayload($pedido));

        if (empty($respuesta['id_transaccion']) || empty($respuesta['url_pasarela_pagos'])) {
            Log::error('Libélula: respuesta inesperada al registrar deuda', ['respuesta' => $respuesta]);
            throw new LibelulaException('Libélula no devolvió la URL de pago.');
        }

        return [
            'id_transaccion'     => (string) $respuesta['id_transaccion'],
            'url_pasarela_pagos' => (string) $respuesta['url_pasarela_pagos'],
        ];
    }

    /**
     * Consulta si el cobro ya fue pagado.
     * Devuelve null si aún no está pagado, o ['monto_pagado' => ?float, 'factura_url' => ?string].
     *
     * OJO: la ruta y el formato de respuesta son SUPOSICIONES; confirmar con Libélula.
     * Mientras pruebas, mira storage/logs/laravel.log para ver la respuesta real.
     *
     * @throws LibelulaException
     */
    public function buscarPago(Pedido $pedido): ?array
    {
        $respuesta = $this->post(config('libelula.consulta_path'), [
            'appkey'         => config('libelula.appkey'),
            'id_transaccion' => $pedido->libelula_id_transaccion,
        ]);

        Log::info('Libélula: respuesta de consulta', ['pedido' => $pedido->id_pedido, 'respuesta' => $respuesta]);

        $pago = $respuesta['pagos'][0] ?? $respuesta['deudas'][0] ?? $respuesta;

        $estado = strtolower((string) ($pago['estado'] ?? ''));
        $pagado = filter_var($pago['pagado'] ?? false, FILTER_VALIDATE_BOOLEAN)
            || in_array($estado, ['pagado', 'paid', 'completado', 'completed'], true);

        if (!$pagado) {
            return null;
        }

        return [
            'monto_pagado' => isset($pago['monto_pagado']) ? (float) $pago['monto_pagado']
                : (isset($pago['monto']) ? (float) $pago['monto'] : null),
            'factura_url'  => $pago['facturas'][0]['url'] ?? null,
        ];
    }

    private function post(string $ruta, array $datos): array
    {
        $url = rtrim(config('libelula.base_url'), '/') . '/' . ltrim($ruta, '/');

        try {
            $res = Http::timeout(config('libelula.timeout'))->acceptJson()->asJson()->post($url, $datos);
        } catch (ConnectionException $e) {
            throw new LibelulaException('No se pudo conectar con Libélula: ' . $e->getMessage());
        }

        if ($res->failed()) {
            throw new LibelulaException("Libélula respondió HTTP {$res->status()}: " . $res->body());
        }

        $json = $res->json();
        if (!is_array($json)) {
            throw new LibelulaException('Libélula devolvió una respuesta que no es JSON.');
        }
        if (!empty($json['error'])) {
            throw new LibelulaException($json['mensaje'] ?? 'Libélula devolvió un error.');
        }

        return $json;
    }

    /** Libélula solo puede llamar a URLs públicas (no localhost). */
    private function esUrlPublica(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST) ?: '';
        if ($host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return false;
        }

        return !preg_match('/\.(test|local|localhost)$/i', $host);
    }
}
