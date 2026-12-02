<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function showLoginForm()
    {
        return view('Public.Auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string'],
            'correo' => ['required', 'email'],
        ]);

        $cliente = Cliente::where('nombre', $request->nombre)
            ->where('correo', $request->correo)
            ->first();

        if ($cliente) {
            Session::put('cliente_id', $cliente->id);
            Session::put('cliente_nombre', $cliente->nombre);
            return redirect()->route('home');
        }

        return back()->withErrors([
            'correo' => 'El nombre o correo no coinciden con nuestros registros.',
        ])->onlyInput('nombre', 'correo');
    }

    public function showRegisterForm()
    {
        return view('Public.Auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:clientes'],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $cliente = new Cliente();
        $cliente->nombre = $request->nombre;
        $cliente->paterno = $request->paterno;
        $cliente->materno = $request->materno;
        $cliente->correo = $request->correo;
        $cliente->telefono = $request->telefono;
        $cliente->direccion = $request->direccion;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos', 'public');
            $cliente->foto = $path;
        }

        $cliente->save();

        Session::put('cliente_id', $cliente->id);
        Session::put('cliente_nombre', $cliente->nombre);
        return redirect()->route('home')->with('success', 'Registro exitoso.');
    }

    public function index()
    {
        if (!Session::has('cliente_id')) {
            return redirect()->route('public.login');
        }

        $cliente = Cliente::find(Session::get('cliente_id'));
        return view('Public.mi-perfil', compact('cliente'));
    }

    public function edit()
    {
        if (!Session::has('cliente_id')) {
            return redirect()->route('public.login');
        }

        $cliente = Cliente::find(Session::get('cliente_id'));
        return view('Public.mi-perfil', compact('cliente'));
    }

    public function update(Request $request)
    {
        if (!Session::has('cliente_id')) {
            return redirect()->route('public.login');
        }

        $cliente = Cliente::find(Session::get('cliente_id'));

        $request->validate([
            'nombre' => 'required|string|max:255',
            'paterno' => 'required|string|max:255',
            'materno' => 'required|string|max:255',
            'correo' => 'required|email|max:255|unique:clientes,correo,' . $cliente->id,
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Máximo 2MB
        ]);

        if ($request->hasFile('foto')) {
            if ($cliente->foto) {
                Storage::disk('public')->delete($cliente->foto);
            }
            $path = $request->file('foto')->store('fotos', 'public');
            $cliente->foto = $path;
        }

        $cliente->nombre = $request->nombre;
        $cliente->paterno = $request->paterno;
        $cliente->materno = $request->materno;
        $cliente->correo = $request->correo;
        $cliente->telefono = $request->telefono;
        $cliente->direccion = $request->direccion;
        $cliente->save();

        Session::put('cliente_nombre', $cliente->nombre);
        return redirect()->route('public.dashboard')->with('success', 'Perfil actualizado correctamente.');
    }

    public function destroy()
    {
        $cliente = Cliente::findOrFail(Session::get('cliente_id'));

        // Verificamos si el cliente tiene pedidos
        if ($cliente->pedidos()->exists()) {
            return redirect()->back()->with('error', 'No puedes eliminar tu cuenta porque ya tienes pedidos realizados. Contacta con soporte si necesitas ayuda.');
        }

        // Si no tiene pedidos → sí lo borramos
        if ($cliente->foto) {
            Storage::disk('public')->delete($cliente->foto);
        }

        $cliente->delete();

        Session::forget(['cliente_id', 'cliente_nombre', 'cliente_paterno', 'cliente_materno']);
        // O también: Session::flush();

        return redirect()->route('home')->with('success', '¡Tu cuenta ha sido eliminada correctamente!');
    }

    public function logout()
    {
        Session::forget(['cliente_id', 'cliente_nombre']);
        return redirect()->route('home')->with('success', 'Sesión cerrada correctamente.');
    }
}
