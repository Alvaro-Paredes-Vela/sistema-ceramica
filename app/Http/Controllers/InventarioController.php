<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Inventario;

class InventarioController extends Controller
{
    // 1. Ventas por Mes
    public function ventasMes()
    {
        $ventasRaw = DB::table('pedidos')
            ->where('estado', 'Aprobado')
            ->whereYear('fecha_pedido', now()->year)
            ->selectRaw('MONTH(fecha_pedido) as mes, SUM(total_pagar) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');

        $meses = [];
        $ventas = [];

        for ($i = 1; $i <= 12; $i++) {
            $meses[] = Carbon::create()->month($i)->translatedFormat('F');
            $ventas[] = $ventasRaw[$i] ?? 0;
        }

        $totalAnual = array_sum($ventas);
        $mesActual = $ventas[now()->month - 1] ?? 0;
        $mesAnterior = now()->month > 1 ? ($ventas[now()->month - 2] ?? 0) : 0;
        $crecimiento = $mesAnterior > 0 ? round((($mesActual - $mesAnterior) / $mesAnterior) * 100, 1) : 0;

        return view('admin.reportes.ventas-mes', compact(
            'meses',
            'ventas',
            'totalAnual',
            'mesActual',
            'crecimiento'
        ));
    }

    // 2. Top 10 Productos Más Vendidos
    public function topProductos()
    {
        $productos = DB::table('detalle_pedidos as d')
            ->join('pedidos as p', 'd.id_pedido', '=', 'p.id_pedido')
            ->join('productos as pr', 'd.id_producto', '=', 'pr.id_producto')
            ->where('p.estado', 'Aprobado')
            ->select(
                'pr.id_producto',
                'pr.nombre',
                DB::raw('SUM(d.cantidad_cajas) as total_cajas'),
                DB::raw('SUM(d.cantidad_cajas * d.precio_caja) as total_bs')
            )
            ->groupBy('pr.id_producto', 'pr.nombre')
            ->orderByDesc('total_cajas')
            ->limit(10)
            ->get();

        return view('admin.reportes.top-productos', compact('productos'));
    }

    // 3. Estado de Pedidos
    public function pedidosEstado()
    {
        $pendientes = DB::table('pedidos')->where('estado', 'Pendiente')->count();
        $aprobados  = DB::table('pedidos')->where('estado', 'Aprobado')->count();
        $rechazados = DB::table('pedidos')->where('estado', 'Rechazado')->count();
        $total      = $pendientes + $aprobados + $rechazados;

        return view('admin.reportes.pedidos-estado', compact(
            'pendientes',
            'aprobados',
            'rechazados',
            'total'
        ));
    }

    // 4. Stock Crítico - CORREGIDO 100%
    public function stockBajo()
    {
        $productos = Inventario::with(['producto.medida', 'producto.categoria'])
            ->whereRaw('stock_actual <= stock_minimo')
            ->orderBy('stock_actual')
            ->get();

        return view('admin.reportes.stock-bajo', compact('productos'));
    }
}
