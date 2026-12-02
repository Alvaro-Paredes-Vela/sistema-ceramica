<?php

return [
    'por_defecto' => 'qr',

    'metodos' => [
        \App\Services\Pago\PagoTarjetaStrategy::class,   // <-- NUEVA
        \App\Services\Pago\PagoQRStrategy::class,
        \App\Services\Pago\PagoTransferenciaStrategy::class,
        \App\Services\Pago\PagoEfectivoStrategy::class,
    ],

    'qr' => ['imagen' => 'img/qr-banca-movil.jpeg'],

    // CAMBIA ESTOS DATOS por los reales
    'transferencia' => [
        'banco'       => env('PAGO_BANCO', 'Banco Unión'),
        'tipo_cuenta' => env('PAGO_TIPO_CUENTA', 'Caja de ahorros'),
        'cuenta'      => env('PAGO_CUENTA', '10000054894940'),
        'titular'     => env('PAGO_TITULAR', 'Tu Hogar Cerámica'),
    ],

    'efectivo' => [
        'direccion' => env('PAGO_TIENDA_DIRECCION', 'Av. Cv Nte. Andres Ibañez'),
        'horario'   => env('PAGO_TIENDA_HORARIO', 'Lunes a sábado, 8:00 a 18:00'),
    ],
];
