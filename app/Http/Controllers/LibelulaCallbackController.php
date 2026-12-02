<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Services\Pago\PagoService;
use Illuminate\Http\Request;

/**
 * Aviso de pago que Libélula envía por GET: /libelula/callback?transaction_id=XXXX
 * No se confía en el aviso: solo indica qué pedido revisar, y el pago se
 * comprueba consultando a Libélula antes de aprobar.
 */
class LibelulaCallbackController extends Controller
{
    public function __invoke(Request $request, PagoService $pagos)
    {
        $transaccion = $request->input('transaction_id');
        if (!$transaccion) {
            return response()->json(['error' => 1, 'mensaje' => 'Falta transaction_id'], 400);
        }

        $pedido = Pedido::where('libelula_id_transaccion', $transaccion)->first();
        if (!$pedido) {
            return response()->json(['error' => 1, 'mensaje' => 'Transacción desconocida'], 404);
        }

        $pagos->obtener($pedido->metodo_pago)->verificar($pedido);

        return response()->json(['error' => 0, 'mensaje' => 'ok']);
    }
}
