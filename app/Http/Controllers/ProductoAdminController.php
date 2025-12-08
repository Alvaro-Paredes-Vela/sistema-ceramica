<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\TipoCeramica;
use App\Models\Medida;
use App\Models\Inventario;
use Illuminate\Http\Request;

class ProductoAdminController extends Controller
{
    // Función privada para verificar si es Gerente
    private function soloGerente()
    {
        if (session('cargo') !== 'Gerente') {
            abort(403, 'Acceso denegado: Solo el Gerente puede realizar esta acción.');
        }
    }

    public function index()
    {
        if (!session('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $productos = Producto::with(['categoria', 'tipoCeramica', 'medida', 'inventario'])
            ->latest()
            ->get();

        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $this->soloGerente(); // Solo Gerente

        $categorias = Categoria::orderBy('nombre_cat')->get();
        $tipos      = TipoCeramica::orderBy('nombre')->get();
        $medidas    = Medida::orderBy('ancho_cm')->get();

        return view('admin.productos.create', compact('categorias', 'tipos', 'medidas'));
    }

    public function store(Request $request)
    {
        $this->soloGerente(); // Solo Gerente

        $request->validate([
            'nombre'           => 'required|string|max:200',
            'precio_caja'      => 'required|numeric|min:0',
            'piezas_por_caja'  => 'required|integer|min:1',
            'imagen'           => 'required|image|mimes:jpg,jpeg,png|max:5048',
            'id_categoria'     => 'required|exists:categorias,id_categoria',
            'id_tipo_ceramica' => 'required|exists:tipo_ceramicas,id_tipo_ceramica',
            'id_medida'        => 'required|exists:medidas,id_medida',
        ]);

        $imagen = $request->file('imagen');
        $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
        $imagen->move(public_path('img/productos'), $nombreImagen);

        $producto = Producto::create([
            'nombre'           => $request->nombre,
            'precio_caja'      => $request->precio_caja,
            'piezas_por_caja'  => $request->piezas_por_caja,
            'imagen'           => 'img/productos/' . $nombreImagen,
            'activo'           => 1,
            'id_categoria'     => $request->id_categoria,
            'id_tipo_ceramica' => $request->id_tipo_ceramica,
            'id_medida'        => $request->id_medida,
        ]);

        Inventario::create([
            'id_producto'     => $producto->id_producto,
            'stock_actual'    => 0,
            'total_vendido'   => 0,
            'stock_minimo'    => 10
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente');
    }

    public function edit($id)
    {
        $this->soloGerente(); // Solo Gerente

        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        $tipos = TipoCeramica::all();
        $medidas = Medida::all();

        return view('admin.productos.edit', compact('producto', 'categorias', 'tipos', 'medidas'));
    }

    public function update(Request $request, $id)
    {
        $this->soloGerente(); // Solo Gerente

        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre'           => 'required|string|max:200',
            'precio_caja'      => 'required|numeric',
            'piezas_por_caja'  => 'required|integer|min:1',
            'imagen'           => 'nullable|image|mimes:jpg,jpeg,png|max:5048',
            'id_categoria'     => 'required',
            'id_tipo_ceramica' => 'required',
            'id_medida'        => 'required',
            'activo'           => 'required|in:0,1'
        ]);

        $datos = $request->only([
            'nombre',
            'precio_caja',
            'piezas_por_caja',
            'id_categoria',
            'id_tipo_ceramica',
            'id_medida',
            'activo'
        ]);

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && file_exists(public_path($producto->imagen))) {
                unlink(public_path($producto->imagen));
            }
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('img/productos'), $nombreImagen);
            $datos['imagen'] = 'img/productos/' . $nombreImagen;
        }

        $producto->update($datos);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado');
    }

    public function ingresarStock(Request $request)
    {
        $this->soloGerente(); // Solo Gerente puede ingresar stock

        $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'cantidad'    => 'required|integer|min:1|max:9999'
        ]);

        $inventario = Inventario::where('id_producto', $request->id_producto)->firstOrFail();
        $anterior = $inventario->stock_actual;
        $inventario->stock_actual += $request->cantidad;
        $inventario->save();

        return back()->with('success', "Stock actualizado: +{$request->cantidad} cajas (antes: {$anterior})");
    }
}
