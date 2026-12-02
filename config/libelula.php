<?php

return [
    // AppKey de Libélula. Va SOLO en .env, nunca en el código ni en git.
    'appkey' => env('LIBELULA_APPKEY'),

    'base_url' => env('LIBELULA_BASE_URL', 'https://api.libelula.bo'),

    'timeout' => (int) env('LIBELULA_TIMEOUT', 20),

    // Libélula exige correo del cliente; se usa este si el cliente no tiene.
    'email_por_defecto' => env('LIBELULA_EMAIL_DEFECTO'),

    // URL pública del aviso de pago. Vacía en local (localhost no es accesible desde Internet).
    'callback_url' => env('LIBELULA_CALLBACK_URL'),

    // SUPOSICIÓN: confirmar con Libélula la ruta exacta de consulta de pagos.
    'consulta_path' => env('LIBELULA_CONSULTA_PATH', '/rest/deuda/consultar_deudas'),
];
