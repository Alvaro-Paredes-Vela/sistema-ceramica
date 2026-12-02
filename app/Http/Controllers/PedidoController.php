<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Services\Pago\PagoException;
use App\Services\Pago\PagoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    public function __construct(private PagoService $pagos) {}

    public function calcular($id_producto)
    {
        $producto = Producto::findOrFail($id_producto);
        return view('Public.calcular', compact('producto'));
    }

    /** Cálculo único (lo usan procesar y confirmar, así el cliente no puede alterar el precio). */
    private function calcularPedido(Producto $producto, float $area): array
    {
        $m2PorPieza = ($producto->medida->ancho_cm / 100) * ($producto->medida->largo_cm / 100);
        $m2PorCaja  = $m2PorPieza * $producto->piezas_por_caja;
        $cajas      = (int) ceil(($area / $m2PorCaja) * 1.10); // +10% desperdicio

        return [
            'cajas'    => $cajas,
            'total'    => $cajas * $producto->precio_caja,
            'baldosas' => $cajas * $producto->piezas_por_caja,
        ];
    }

    // Muestra el resumen (aún NO crea pedido)
    public function procesar(Request $request)
    {
        $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'area_m2'     => 'required|numeric|min:0.1',
        ]);

        $producto = Producto::findOrFail($request->id_producto);
        $area = $request->area_m2;

        $calc       = $this->calcularPedido($producto, (float) $area);
        $cajasFinal = $calc['cajas'];
        $total      = $calc['total'];
        $baldosas   = $calc['baldosas'];

        $metodos = $this->pagos->todas();

        return view('Public.resumen', compact(
            'producto',
            'area',
            'cajasFinal',
            'baldosas',
            'total',
            'metodos'
        ));
    }

    // Aquí SÍ se crea el pedido, solo cuando el cliente confirma
    public function confirmar(Request $request)
    {
        $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'area_m2'     => 'required|numeric|min:0.1',
            'metodo_pago' => ['required', Rule::in($this->pagos->codigos())],
        ]);

        $producto = Producto::findOrFail($request->id_producto);
        $calc = $this->calcularPedido($producto, (float) $request->area_m2);

        $stockDisponible = $producto->inventario?->stock_actual ?? 0;
        if ($stockDisponible < $calc['cajas']) {
            return redirect()->route('catalogo')
                ->with('error', "Lo sentimos, no hay suficiente stock. Solo quedan {$stockDisponible} caja(s) de «{$producto->nombre}».");
        }

        $estrategia = $this->pagos->obtener($request->metodo_pago);

        $pedido = Pedido::create(array_merge([
            'id_cliente'   => session('cliente_id'),
            'area_m2'      => $request->area_m2,
            'total_pagar'  => $calc['total'],
            'metodo_pago'  => $estrategia->codigo(),
            'estado'       => 'Pendiente',
            'fecha_pedido' => now(),
        ], $estrategia->atributosPedido()));

        DetallePedido::create([
            'id_pedido'      => $pedido->id_pedido,
            'id_producto'    => $producto->id_producto,
            'cantidad_cajas' => $calc['cajas'],
            'precio_caja'    => $producto->precio_caja,
        ]);

        // Pasarela (tarjeta): se redirige al cliente a Libélula. Los demás métodos devuelven null.
        try {
            $urlExterna = $estrategia->iniciar($pedido);
        } catch (PagoException $e) {
            Log::error("Pago {$estrategia->codigo()} pedido {$pedido->id_pedido}: " . $e->getMessage());

            return redirect()->route('pedido.ver', $pedido->id_pedido)
                ->with('error', 'No pudimos conectar con la pasarela de pago. Intentá de nuevo con el botón de pagar.');
        }

        if ($urlExterna) {
            return redirect()->away($urlExterna);
        }

        return redirect()->route('pedido.ver', $pedido->id_pedido)
            ->with('success', $estrategia->mensajeConfirmacion());
    }

    /** Reintentar / continuar el pago con pasarela. */
    public function pagar($id)
    {
        $pedido = Pedido::with('detalles.producto', 'cliente')->findOrFail($id);

        if ($pedido->id_cliente != session('cliente_id')) {
            abort(403, 'Este pedido no te pertenece.');
        }

        if ($pedido->estado === 'Aprobado') {
            return redirect()->route('pedido.espera', $pedido->id_pedido);
        }

        $estrategia = $this->pagos->obtener($pedido->metodo_pago);

        try {
            $urlExterna = $estrategia->iniciar($pedido);
        } catch (PagoException $e) {
            Log::error("Pago {$estrategia->codigo()} pedido {$pedido->id_pedido}: " . $e->getMessage());

            return redirect()->route('pedido.ver', $pedido->id_pedido)
                ->with('error', 'No pudimos conectar con la pasarela de pago. Intentá nuevamente en unos minutos.');
        }

        return $urlExterna
            ? redirect()->away($urlExterna)
            : redirect()->route('pedido.ver', $pedido->id_pedido);
    }

    public function ver($id)
    {
        $pedido = Pedido::with('detalles.producto', 'cliente')->findOrFail($id);
        $estrategia = $this->pagos->obtener($pedido->metodo_pago);

        return view('Public.pedido', compact('pedido', 'estrategia'));
    }

    public function subirComprobante(Request $request, $id_pedido)
    {
        $pedido = Pedido::findOrFail($id_pedido);
        $estrategia = $this->pagos->obtener($pedido->metodo_pago);

        if (!$estrategia->requiereComprobante()) {
            return redirect()->route('pedido.ver', $pedido->id_pedido)
                ->with('error', 'Este método de pago no requiere comprobante.');
        }

        $request->validate([
            'comprobante' => 'required|image|mimes:jpeg,png,jpg|max:5048',
        ]);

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
        $estrategia = $this->pagos->obtener($pedido->metodo_pago);

        // Pasarela: al volver de pagar (o en cada refresco) se consulta si ya se pagó.
        // En QR, transferencia y efectivo no hace nada.
        $estrategia->verificar($pedido);
        $pedido->refresh();

        return view('Public.pedido-espera', compact('pedido', 'estrategia'));
    }

    public function facturaPdf($id_pedido)
    {
        $pedido = Pedido::with(['cliente', 'detalles.producto'])->findOrFail($id_pedido);

        if ($pedido->id_cliente != session('cliente_id')) {
            abort(403, 'Esta factura no te pertenece.');
        }

        if ($pedido->estado !== 'Aprobado') {
            abort(403, 'La factura solo está disponible cuando el pago está APROBADO.');
        }

        $pdf = Pdf::loadView('Public.factura-pdf', compact('pedido'))
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans');

        return $pdf->download("Factura_TuHogar_Pedido_{$pedido->id_pedido}.pdf");
    }
}
