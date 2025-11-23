<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PedidoAdminController extends Controller
{
    public function pendientes()
    {
        $this->checkAuth();
        $pedidos = Pedido::where('estado', 'Pendiente')
            ->whereNotNull('comprobante_image')
            ->with(['cliente', 'detalles.producto'])
            ->addSelect(['pedidos.*']) // Forza que traiga todos los campos
            ->latest()
            ->get();

        return view('admin.pedidos.pendientes', compact('pedidos'));
    }

    public function aprobados()
    {
        $this->checkAuth();
        $pedidos = Pedido::where('estado', 'Aprobado')
            ->with('cliente', 'detalles.producto', 'empleado')
            ->latest()
            ->get();

        return view('admin.pedidos.aprobados', compact('pedidos'));
    }

    public function rechazados()
    {
        $this->checkAuth();
        $pedidos = Pedido::where('estado', 'Rechazado')
            ->with('cliente', 'detalles.producto', 'empleado')
            ->latest()
            ->get();

        return view('admin.pedidos.rechazados', compact('pedidos'));
    }

    public function aprobar($id)
    {
        $this->checkAuth();
        $pedido = Pedido::with('detalles')->findOrFail($id);

        foreach ($pedido->detalles as $detalle) {
            $inventario = Inventario::firstOrCreate(['id_producto' => $detalle->id_producto]);
            $inventario->decrement('stock_actual', $detalle->cantidad_cajas);
            $inventario->increment('total_vendido', $detalle->cantidad_cajas);
            $inventario->ultima_actualizacion = now();
            $inventario->save();
        }

        $pedido->update([
            'estado'           => 'Aprobado',
            'id_empleado'      => session('empleado_id'),
            'fecha_aprobacion' => now()
        ]);

        return back()->with('success', '¡Pedido APROBADO y stock actualizado!');
    }

    public function rechazar(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate(['motivo_rechazo' => 'required|string|max:500']);

        $pedido = Pedido::findOrFail($id);
        // AQUÍ ESTÁ LA CLAVE: BORRAMOS EL COMPROBANTE ANTERIOR
        if ($pedido->comprobante_image) {
            // Borra físicamente el archivo del servidor
            Storage::disk('public')->delete($pedido->comprobante_image);
            // Y ponemos null en la base de datos
            $pedido->comprobante_image = null;
        }
        Pedido::findOrFail($id)->update([
            'estado'         => 'Rechazado',
            'motivo_rechazo' => $request->motivo_rechazo,
            'id_empleado'    => session('empleado_id'),
            'fecha_aprobacion' => null
        ]);

        return back()->with('success', 'Pedido rechazado correctamente');
    }

    private function checkAuth()
    {
        if (!session('empleado_id')) {
            abort(403, 'Acceso no autorizado');
        }
    }
}
