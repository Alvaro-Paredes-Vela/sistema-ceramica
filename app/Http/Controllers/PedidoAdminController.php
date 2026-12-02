<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\Pago\PagoService;
use Illuminate\Support\Facades\DB;

class PedidoAdminController extends Controller
{
    public function __construct(private PagoService $pagos) {}
    private function verificarAcceso()
    {
        if (!session('empleado_id')) {
            abort(403, 'Debes iniciar sesión');
        }
        // Ambos cargos pueden ver y gestionar pedidos → no bloqueamos nada aquí
    }

    public function pendientes()
    {
        $this->verificarAcceso();

        $metodosSinComprobante = array_merge(
            $this->pagos->codigosCobroManual(),
            $this->pagos->codigosAutomaticos()
        );

        $pedidos = Pedido::where('estado', 'Pendiente')
            ->where(function ($q) use ($metodosSinComprobante) {
                $q->whereNotNull('comprobante_image')
                    ->orWhereIn('metodo_pago', $metodosSinComprobante);
            })
            ->with(['cliente', 'detalles.producto'])
            ->latest()
            ->get();

        $pedidos->each(function (Pedido $pedido): void {
            $pedido->setAttribute(
                'pago_automatico',
                $this->pagos->obtener($pedido->metodo_pago)->esAutomatico()
            );
        });

        return view('admin.pedidos.pendientes', compact('pedidos'));
    }

    public function aprobados()
    {
        $this->verificarAcceso();

        $pedidos = Pedido::where('estado', 'Aprobado')
            ->with('cliente', 'detalles.producto', 'empleado')
            ->latest()
            ->get();

        return view('admin.pedidos.aprobados', compact('pedidos'));
    }

    public function rechazados()
    {
        $this->verificarAcceso();

        $pedidos = Pedido::where('estado', 'Rechazado')
            ->with('cliente', 'detalles.producto', 'empleado')
            ->latest()
            ->get();

        return view('admin.pedidos.rechazados', compact('pedidos'));
    }

    public function aprobar($id)
    {
        $this->verificarAcceso();

        $pedido = Pedido::with('detalles')->findOrFail($id);

        if ($pedido->estado === 'Aprobado') {
            return back()->with('error', 'Este pedido ya estaba aprobado.');
        }

        $estrategia = $this->pagos->obtener($pedido->metodo_pago);

        if ($estrategia->esAutomatico()) {
            $estrategia->verificar($pedido);
            $pedido->refresh();

            if ($pedido->estado !== 'Aprobado') {
                return back()->with('error', 'Libélula todavía no confirma el pago. El pedido sigue pendiente y no se descontó stock.');
            }

            return back()->with('success', 'Pago confirmado por Libélula y pedido aprobado.');
        }

        if ($estrategia->requiereComprobante() && !$pedido->comprobante_image) {
            return back()->with('error', 'El cliente aún no subió el comprobante.');
        }

        if (!$pedido->aprobarPago(session('empleado_id'))) {
            return back()->with('error', 'Este pedido ya no está pendiente.');
        }

        return back()->with('success', '¡Pedido APROBADO y stock actualizado!');
    }

    public function rechazar(Request $request, $id)
    {
        $this->verificarAcceso();

        $request->validate(['motivo_rechazo' => 'required|string|max:500']);

        $pedido = Pedido::findOrFail($id);

        if ($pedido->comprobante_image) {
            Storage::disk('public')->delete($pedido->comprobante_image);
            $pedido->comprobante_image = null;
            $pedido->save();
        }

        $pedido->update([
            'estado'         => 'Rechazado',
            'motivo_rechazo' => $request->motivo_rechazo,
            'id_empleado'    => session('empleado_id'),
        ]);

        return back()->with('success', 'Pedido rechazado correctamente');
    }
}
