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
        return view('admin.Auth.login');
    }

    // PROCESAR LOGIN - AQUÍ ESTÁ EL CAMBIO CLAVE
    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $empleado = Empleado::where('login', $request->login)->first();

        if ($empleado && Hash::check($request->password, $empleado->password)) {

            // CORREGIMOS EL CARGO PARA QUE SEA EXACTAMENTE "Gerente" o "Encargado de Ventas"
            $cargo = trim($empleado->cargo);
            $cargoFinal = (strtolower($cargo) === 'gerente') ? 'Gerente' : 'Encargado de Ventas';

            // GUARDAMOS TODO LO NECESARIO
            session([
                'empleado'       => $empleado,
                'empleado_id'    => $empleado->id,
                'empleado_nombre' => $empleado->nombre,
                'cargo'          => $cargoFinal,  // ← ESTE ES EL QUE USAN TUS OTROS CONTROLADORES
            ]);

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'login' => 'El login o la contraseña no coinciden.',
        ])->onlyInput('login');
    }

    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('admin.Auth.register');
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

    // Dashboard
    public function index()
    {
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
        return view('admin.empleados.create');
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

        return redirect()->route('admin.empleados')->with('success', 'Empleado creado correctamente.');
    }

    // Mostrar detalles de un empleado
    public function show($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $empleado = Empleado::findOrFail($id);
        return view('admin.empleados.show', compact('empleado'));
    }

    // Mostrar formulario de edición de empleado
    public function edit($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $empleado = Empleado::findOrFail($id);
        return view('admin.empleados.edit', compact('empleado'));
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

        return redirect()->route('admin.empleados')->with('success', 'Empleado actualizado correctamente.');
    }

    // Eliminar empleado
    public function destroy($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $empleado = Empleado::findOrFail($id);
        $empleado->delete();
        return redirect()->route('admin.empleados')->with('success', 'Empleado eliminado correctamente.');
    }

    // Listar clientes
    public function indexClientes()
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $clientes = Cliente::orderBy('nombre')->paginate(15);
        return view('admin.clientes.lista', compact('clientes'));
    }

    // Crear cliente
    public function createCliente()
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        return view('admin.clientes.create');
    }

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

    public function showCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $cliente = Cliente::findOrFail($id);
        return view('admin.clientes.show', compact('cliente'));
    }

    public function editCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $cliente = Cliente::findOrFail($id);
        return view('admin.clientes.edit', compact('cliente'));
    }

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

    public function destroyCliente($id)
    {
        if (!Session::has('empleado_id')) {
            return redirect()->route('admin.login');
        }
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('admin.clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }

    // CERRAR SESIÓN - AHORA SÍ LIMPIA TODO
    public function logout(Request $request)
    {
        $request->session()->flush(); // ← Borra todo: empleado, cargo, id, etc.
        return redirect()->route('admin.login');
    }

    // LISTA COMPLETA DE EMPLEADOS (solo Gerente)
    public function indexEmpleadosList()
    {
        if (session('cargo') !== 'Gerente') {
            abort(403, 'Solo el Gerente puede ver la lista de empleados.');
        }

        $empleados = Empleado::orderBy('nombre')->paginate(10);

        return view('admin.empleados.lista', compact('empleados'));
    }

    // LISTA COMPLETA DE CLIENTES (Gerente y Encargado de Ventas)
    public function indexClientesList()
    {
        if (!session('empleado_id')) {
            return redirect()->route('admin.login');
        }

        $clientes = Cliente::orderBy('nombre')->paginate(15);

        return view('admin.clientes.lista', compact('clientes'));
    }
}
