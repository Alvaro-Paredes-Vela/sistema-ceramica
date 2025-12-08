<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PedidoController extends Controller
{
    public function calcular($id_producto)
    {
        $producto = Producto::findOrFail($id_producto);
        return view('public.calcular', compact('producto'));
    }

    // 2. Procesa el formulario y muestra el resumen detallado (aún NO crea pedido)
    public function procesar(Request $request)
    {
        $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'area_m2'     => 'required|numeric|min:0.1',
        ]);

        $producto = Producto::findOrFail($request->id_producto);
        $area = $request->area_m2;

        // CÁLCULO
        $m2PorPieza = ($producto->medida->ancho_cm / 100) * ($producto->medida->largo_cm / 100);
        $m2PorCaja  = $m2PorPieza * $producto->piezas_por_caja;
        $cajasBase  = $area / $m2PorCaja;
        $cajasFinal = ceil($cajasBase * 1.10); // +10% desperdicio
        $total      = $cajasFinal * $producto->precio_caja;
        $baldosas   = $cajasFinal * $producto->piezas_por_caja;

        return view('public.resumen', compact(
            'producto',
            'area',
            'cajasFinal',
            'baldosas',
            'total'
        ));
    }

    // 3. ¡ACÁ SÍ SE CREA EL PEDIDO! Solo cuando el cliente confirma
    public function confirmar(Request $request)
    {
        $request->validate([
            'id_producto' => 'required',
            'area_m2'     => 'required|numeric',
            'cajas'       => 'required|integer',
            'total'       => 'required|numeric',
        ]);

        $producto = Producto::findOrFail($request->id_producto);

        $inventario = $producto->inventario;
        $stockDisponible = $inventario?->stock_actual ?? 0;

        // REDIRECCIÓN CORRECTA A LA LISTA DE PRODUCTOS
        if ($stockDisponible < $request->cajas) {
            return redirect()->route('catalogo')
                ->with('error', "Lo sentimos, no hay suficiente stock. Solo quedan {$stockDisponible} caja(s) de «{$producto->nombre}».");
        }

        $qrFijo = 'img/qr-banca-movil.jpeg';

        $pedido = Pedido::create([
            'id_cliente'    =>  session('cliente_id'),
            'area_m2'       => $request->area_m2,
            'total_pagar'   => $request->total,
            'qr_image'      => $qrFijo,
            'estado'        => 'Pendiente',
            'fecha_pedido'  => now()
        ]);

        DetallePedido::create([
            'id_pedido'      => $pedido->id_pedido,
            'id_producto'    => $producto->id_producto,
            'cantidad_cajas' => $request->cajas,
            'precio_caja'    => $producto->precio_caja
        ]);

        return redirect()->route('pedido.ver', $pedido->id_pedido)
            ->with('success', '¡Pedido confirmado! Ahora depositá y subí tu comprobante.');
    }

    public function ver($id)
    {
        $pedido = Pedido::with('detalles.producto', 'cliente')->findOrFail($id);
        return view('public.pedido', compact('pedido'));
    }

    public function subirComprobante(Request $request, $id_pedido)
    {
        $request->validate([
            'comprobante' => 'required|image|mimes:jpeg,png,jpg|max:5048'
        ]);

        $pedido = Pedido::findOrFail($id_pedido);

        if ($request->hasFile('comprobante')) {
            $path = $request->file('comprobante')->store('comprobantes', 'public');
            $pedido->comprobante_image = $path;
            $pedido->estado = 'Pendiente';
            $pedido->save();
        }

        return redirect()->route('pedido.espera', $pedido->id_pedido)
            ->with('success', '¡Comprobante enviado! Estamos revisando tu pago...');
    }

    public function espera($id)
    {
        $pedido = Pedido::with('detalles.producto', 'cliente')->findOrFail($id);
        return view('public.pedido-espera', compact('pedido'));
    }

    public function facturaPdf($id_pedido)
    {
        // Buscamos el pedido
        $pedido = Pedido::with(['cliente', 'detalles.producto'])->findOrFail($id_pedido);

        // Seguridad básica: solo el dueño del pedido puede descargar
        if ($pedido->id_cliente != session('cliente_id')) {
            abort(403, 'Esta factura no te pertenece.');
        }

        // Solo si está aprobado
        if ($pedido->estado !== 'Aprobado') {
            abort(403, 'La factura solo está disponible cuando el pago está APROBADO.');
        }

        // Generamos el PDF
        $pdf = Pdf::loadView('public.factura-pdf', compact('pedido'))
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans');

        $nombreArchivo = "Factura_TuHogar_Pedido_{$pedido->id_pedido}.pdf";

        // Descarga directa
        return $pdf->download($nombreArchivo);
    }
}
