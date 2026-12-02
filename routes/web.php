<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PedidoAdminController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoAdminController;
use App\Http\Controllers\MaestrosController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LibelulaCallbackController;

// Ruta raíz muestra la vista pública para clientes
Route::get('/', function () {
    return view('public.home');
})->name('home');

// Rutas para clientes (public)
Route::prefix('public')->name('public.')->group(function () {
    Route::get('/login', [ClienteController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ClienteController::class, 'login']);
    Route::get('/register', [ClienteController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [ClienteController::class, 'register']);
    Route::get('/dashboard', [ClienteController::class, 'index'])->name('dashboard');
    Route::get('/edit', [ClienteController::class, 'edit'])->name('edit');
    Route::put('/update', [ClienteController::class, 'update'])->name('update');
    Route::delete('/destroy', [ClienteController::class, 'destroy'])->name('destroy');
    Route::post('/logout', [ClienteController::class, 'logout'])->name('logout');

    // RUTAS PÚBLICAS
    Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index'])
        ->name('producto.lista');

    Route::get('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'show'])
        ->name('producto.detalle');

    Route::get('/contacto', [ProductoController::class, 'mostrar'])
        ->name('contacto');

    // Enviar mensaje de contacto (POST)
    Route::post('/contacto/enviar', [ProductoController::class, 'enviar'])
        ->name('contacto.enviar');

    // Página principal del blog (lista de publicaciones)
    Route::get('/blog', [ProductoController::class, 'indexblog'])
        ->name('blog');

    // Detalle de una publicación (cuando ya tengas artículos reales)
    Route::get('/blog/{slug}', [ProductoController::class, 'showblog'])
        ->name('blog.show');
});

// Rutas para empleados (admin)
Route::get('/admin', [EmpleadoController::class, 'showLoginForm'])->name('login');
Route::prefix('admin')->name('admin.')->group(function () {
    // Login y registro
    Route::get('/login', [EmpleadoController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [EmpleadoController::class, 'login']);
    Route::get('/register', [EmpleadoController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [EmpleadoController::class, 'register']);
    Route::post('/logout', [EmpleadoController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [EmpleadoController::class, 'index'])->name('dashboard');

    // CRUD para empleados
    Route::get('/empleados', [EmpleadoController::class, 'index'])->name('empleados.index');
    Route::get('/empleados/create', [EmpleadoController::class, 'create'])->name('empleados.create');
    Route::post('/empleados', [EmpleadoController::class, 'store'])->name('empleados.store');
    Route::get('/empleados/{id}', [EmpleadoController::class, 'show'])->name('empleados.show');
    Route::get('/empleados/{id}/edit', [EmpleadoController::class, 'edit'])->name('empleados.edit');
    Route::put('/empleados/{id}', [EmpleadoController::class, 'update'])->name('empleados.update');
    Route::delete('/empleados/{id}', [EmpleadoController::class, 'destroy'])->name('empleados.destroy');

    // CRUD para clientes
    Route::get('/clientes', [EmpleadoController::class, 'indexClientes'])->name('clientes.index');
    Route::get('/clientes/create', [EmpleadoController::class, 'createCliente'])->name('clientes.create');
    Route::post('/clientes', [EmpleadoController::class, 'storeCliente'])->name('clientes.store');
    Route::get('/clientes/{id}', [EmpleadoController::class, 'showCliente'])->name('clientes.show');
    Route::get('/clientes/{id}/edit', [EmpleadoController::class, 'editCliente'])->name('clientes.edit');
    Route::put('/clientes/{id}', [EmpleadoController::class, 'updateCliente'])->name('clientes.update');
    Route::delete('/clientes/{id}', [EmpleadoController::class, 'destroyCliente'])->name('clientes.destroy');

    Route::get('/pendientes', [PedidoAdminController::class, 'pendientes'])->name('pendientes');
    Route::get('/aprobados', [PedidoAdminController::class, 'aprobados'])->name('aprobados');
    Route::get('/rechazados', [PedidoAdminController::class, 'rechazados'])->name('rechazados');

    Route::post('/pedido/{id}/aprobar', [PedidoAdminController::class, 'aprobar'])->name('pedido.aprobar');
    Route::post('/pedido/{id}/rechazar', [PedidoAdminController::class, 'rechazar'])->name('pedido.rechazar');

    Route::get('/productos', [ProductoAdminController::class, 'index'])
        ->name('productos.index');

    Route::get('/productos/nuevo', [ProductoAdminController::class, 'create'])
        ->name('productos.create');

    Route::post('/productos', [ProductoAdminController::class, 'store'])
        ->name('productos.store');

    Route::get('/productos/{id}/editar', [ProductoAdminController::class, 'edit'])
        ->name('productos.edit');

    Route::put('/productos/{id}', [ProductoAdminController::class, 'update'])
        ->name('productos.update');

    // CATEGORÍAS
    Route::get('categorias', [MaestrosController::class, 'categorias'])->name('categorias');
    Route::post('categorias', [MaestrosController::class, 'storeCategoria']);

    // TIPOS DE CERÁMICA
    Route::get('tipos-ceramica', [MaestrosController::class, 'tiposCeramica'])->name('tipos');
    Route::post('tipos-ceramica', [MaestrosController::class, 'storeTipo']);

    // MEDIDAS
    Route::get('medidas', [MaestrosController::class, 'medidas'])->name('medidas');
    Route::post('medidas', [MaestrosController::class, 'storeMedida']);

    // Dentro del grupo admin
    Route::post('/admin/productos/ingresar-stock', [ProductoAdminController::class, 'ingresarStock'])
        ->name('productos.ingresar-stock');


    // gestion de usuarios
    Route::get('/empleadoss', [EmpleadoController::class, 'indexEmpleadosList'])
        ->name('empleados');

    Route::get('/clientes', [EmpleadoController::class, 'indexClientesList'])
        ->name('clientes');
});


Route::get('/catalogo', [ProductoController::class, 'index'])->name('catalogo');
Route::get('/producto/{id}', [ProductoController::class, 'detalle'])->name('producto.detalle');
Route::get('/calcular/{id_producto}', [PedidoController::class, 'calcular'])->name('pedido.calcular');
Route::post('/pedido/procesar', [PedidoController::class, 'procesar'])->name('pedido.procesar');
Route::get('/pedido/{id}', [PedidoController::class, 'ver'])->name('pedido.ver');
Route::post('/pedido/confirmar', [PedidoController::class, 'confirmar'])
    ->name('pedido.confirmar');
Route::post('/pedido/{id}/comprobante', [PedidoController::class, 'subirComprobante'])
    ->name('pedido.subir-comprobante');
Route::get('/pedido/{id}/espera', [PedidoController::class, 'espera'])
    ->name('pedido.espera');

Route::get('/pedido/{id}/pagar', [PedidoController::class, 'pagar'])
    ->name('pedido.pagar');

// Aviso de pago de Libélula (URL pública, sin sesión)
Route::get('/libelula/callback', LibelulaCallbackController::class)
    ->name('libelula.callback');

// routes/web.php
Route::get('/pedido/{id_pedido}/factura-pdf', [PedidoController::class, 'facturaPdf'])
    ->name('pedido.factura');

// Rutas para inventario y reportes
Route::prefix('admin/reportes')->name('admin.reportes.')->group(function () {
    Route::get('/ventas-mes', [InventarioController::class, 'ventasMes'])->name('ventas-mes');
    Route::get('/top-productos', [InventarioController::class, 'topProductos'])->name('top-productos');
    Route::get('/pedidos-estado', [InventarioController::class, 'pedidosEstado'])->name('pedidos-estado');
    Route::get('/stock-bajo', [InventarioController::class, 'stockBajo'])->name('stock-bajo');
});
