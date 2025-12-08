<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\TipoCeramica;
use App\Models\Medida;
use Illuminate\Http\Request;

class MaestrosController extends Controller
{
    // Función que usamos en todos los métodos
    private function soloGerente()
    {
        if (!session('empleado_id')) {
            return redirect()->route('admin.login');
        }

        if (session('cargo') !== 'Gerente') {
            abort(403, 'Acceso denegado: Solo el Gerente puede gestionar categorías, tipos y medidas.');
        }
    }

    public function categorias()
    {
        $this->soloGerente();

        $categorias = Categoria::orderBy('nombre_cat')->get();
        return view('admin.maestros.categorias', compact('categorias'));
    }

    public function storeCategoria(Request $request)
    {
        $this->soloGerente();

        $request->validate([
            'nombre_cat' => 'required|string|max:100|unique:categorias,nombre_cat'
        ]);

        Categoria::create($request->only('nombre_cat'));

        return back()->with('success', 'Categoría agregada correctamente');
    }

    public function tiposCeramica()
    {
        $this->soloGerente();

        $tipos = TipoCeramica::orderBy('nombre')->get();
        return view('admin.maestros.tipos', compact('tipos'));
    }

    public function storeTipo(Request $request)
    {
        $this->soloGerente();

        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipo_ceramicas,nombre'
        ]);

        TipoCeramica::create($request->only('nombre'));

        return back()->with('success', 'Tipo de cerámica agregado');
    }

    public function medidas()
    {
        $this->soloGerente();

        $medidas = Medida::orderBy('ancho_cm')->get();
        return view('admin.maestros.medidas', compact('medidas'));
    }

    public function storeMedida(Request $request)
    {
        $this->soloGerente();

        $request->validate([
            'ancho_cm' => 'required|numeric|min:0.01',
            'largo_cm' => 'required|numeric|min:0.01'
        ]);

        $existe = Medida::where('ancho_cm', $request->ancho_cm)
            ->where('largo_cm', $request->largo_cm)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Esta medida ya existe');
        }

        Medida::create($request->only(['ancho_cm', 'largo_cm']));

        return back()->with('success', 'Medida agregada correctamente');
    }
}
