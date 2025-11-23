<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Pedido;
use App\Models\Producto;

class EmpleadoController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $empleado = Empleado::where('login', $request->login)->first();

        if ($empleado && Hash::check($request->password, $empleado->password)) {

            // GUARDAR EL EMPLEADO COMPLETO EN SESIÓN
            session(['empleado' => $empleado]);

            // OPCIONAL: también podés guardar datos rápidos si querés
            Session::put('empleado_id', $empleado->id);
            Session::put('empleado_nombre', $empleado->nombre);

            // REGENERAR SESIÓN (seguridad + evita que se pierda)
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // SI FALLA → NO GUARDES NADA EN SESIÓN
        return back()->withErrors([
            'login' => 'El login o la contraseña no coinciden.',
        ])->onlyInput('login');
    }

    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('admin.auth.register');
    }

    // Procesar registro (Crear)
    public function register(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255', 'unique:empleados,login'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'sueldo' => ['required', 'numeric', 'min:0'],
            'fechaIngreso' => ['required', 'date'],
            'fechaNacimiento' => ['required', 'date'],
            'sexo' => ['required', 'in:M,F,Otro'],
            'cargo' => ['required', 'string', 'max:255'],
        ]);

        $empleado = Empleado::create($request->only([
            'login',
            'password',
            'nombre',
            'paterno',
            'materno',
            'sueldo',
            'fechaIngreso',
            'fechaNacimiento',
            'sexo',
            'cargo',
        ]));

        Session::put('empleado_id', $empleado->id);
        Session::put('empleado_nombre', $empleado->nombre);

        return redirect()->route('admin.login');
    }

    // Listar empleados
    // DashboardController.php
    public function index()
    {
        // Si no hay empleado en sesión → al login
        if (!session('empleado')) {
            return redirect()->route('login')->with('error', 'Iniciá sesión para continuar');
        }

        $empleado = session('empleado');

        return view('admin.index', [
            'empleado'       => $empleado,
            'pendientes'     => Pedido::where('Estado', 'Pendiente')->count(),
            'aprobados'      => Pedido::where('Estado', 'Aprobado')->count(),
            'rechazados'     => Pedido::where('Estado', 'Rechazado')->count(),
            'totalProductos' => Producto::where('Activo', 1)->count(),
        ]);
    }

    // Mostrar formulario de creación de empleado
    public function create()
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.create');
    }

    // Guardar nuevo empleado
    public function store(Request $request)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'login' => ['required', 'string', 'max:255', 'unique:empleados,login'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'sueldo' => ['required', 'numeric', 'min:0'],
            'fechaIngreso' => ['required', 'date'],
            'fechaNacimiento' => ['required', 'date'],
            'sexo' => ['required', 'in:M,F,Otro'],
            'cargo' => ['required', 'string', 'max:255'],
        ]);

        Empleado::create($request->only([
            'login',
            'password',
            'nombre',
            'paterno',
            'materno',
            'sueldo',
            'fechaIngreso',
            'fechaNacimiento',
            'sexo',
            'cargo',
        ]));

        return redirect()->route('admin.index')->with('success', 'Empleado creado correctamente.');
    }

    // Mostrar detalles de un empleado
    public function show($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $empleado = Empleado::findOrFail($id);
        return view('admin.show', compact('empleado'));
    }

    // Mostrar formulario de edición de empleado
    public function edit($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $empleado = Empleado::findOrFail($id);
        return view('admin.edit', compact('empleado'));
    }

    // Actualizar empleado
    public function update(Request $request, $id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'login' => ['required', 'string', 'max:255', 'unique:empleados,login,' . $id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'sueldo' => ['required', 'numeric', 'min:0'],
            'fechaIngreso' => ['required', 'date'],
            'fechaNacimiento' => ['required', 'date'],
            'sexo' => ['required', 'in:M,F,Otro'],
            'cargo' => ['required', 'string', 'max:255'],
        ]);

        $empleado = Empleado::findOrFail($id);
        $data = $request->only([
            'login',
            'nombre',
            'paterno',
            'materno',
            'sueldo',
            'fechaIngreso',
            'fechaNacimiento',
            'sexo',
            'cargo',
        ]);

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $empleado->update($data);

        return redirect()->route('admin.index')->with('success', 'Empleado actualizado correctamente.');
    }

    // Eliminar empleado
    public function destroy($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $empleado = Empleado::findOrFail($id);
        $empleado->delete();

        return redirect()->route('admin.index')->with('success', 'Empleado eliminado correctamente.');
    }

    // Listar clientes (para empleados)
    public function indexClientes()
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $clientes = Cliente::all();
        return view('admin.clientes.index', compact('clientes'));
    }

    /* ========================================================================================================*/
    // Mostrar formulario de creación de cliente
    public function createCliente()
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.clientes.create');
    }

    // Guardar nuevo cliente
    public function storeCliente(Request $request)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'unique:clientes,correo'],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
        ]);

        Cliente::create($request->only([
            'nombre',
            'paterno',
            'materno',
            'correo',
            'telefono',
            'direccion',
        ]));

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    // Mostrar detalles de un cliente
    public function showCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $cliente = Cliente::findOrFail($id);
        return view('admin.clientes.show', compact('cliente'));
    }

    // Mostrar formulario de edición de cliente
    public function editCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $cliente = Cliente::findOrFail($id);
        return view('admin.clientes.edit', compact('cliente'));
    }

    // Actualizar cliente
    public function updateCliente(Request $request, $id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'paterno' => ['required', 'string', 'max:255'],
            'materno' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'unique:clientes,correo,' . $id],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->only([
            'nombre',
            'paterno',
            'materno',
            'correo',
            'telefono',
            'direccion',
        ]));

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    // Eliminar cliente
    public function destroyCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Session::forget(['empleado_id', 'empleado_nombre']);
        return redirect()->route('admin.login');
    }
}
