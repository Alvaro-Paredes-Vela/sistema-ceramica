<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Medida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactoRecibido;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['medida', 'categoria', 'tipoCeramica'])
            ->where('activo', true)
            ->get(); //->paginate(12);

        return view('public.productos', compact('productos'));
    }

    public function detalle($id)
    {
        $producto = Producto::with('medida')->findOrFail($id);
        return view('public.detalle', compact('producto'));
    }

    public function show($id)
    {
        $producto = Producto::with(['categoria', 'tipoCeramica', 'medida'])
            ->where('activo', 1)
            ->findOrFail($id);

        return view('public.productos.detalle', compact('producto'));
    }

    // Mostrar la vista de contacto
    public function mostrar()
    {
        return view('public.contactar'); // <-- crea esta vista con el código que te di antes
    }

    // Procesar el formulario
    public function enviar(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'telefono'  => 'required|string|max:20',
            'email'     => 'nullable|email|max:100',
            'asunto'    => 'required|string',
            'mensaje'   => 'required|string|max:1000',
        ]);

        // Opción 1: Enviar correo al administrador (recomendado)
        Mail::raw("Nuevo mensaje de contacto:\n\nNombre: {$request->nombre}\nTeléfono: {$request->telefono}\nEmail: {$request->email}\nAsunto: {$request->asunto}\n\nMensaje:\n{$request->mensaje}", function ($message) use ($request) {
            $message->to('paredesvelaalvaro7@gmail.com')
                ->subject('Nuevo Contacto - Tu Hogar Cerámica');
        });

        // Opción 2: Guardar en base de datos (si quieres tener historial)
        // Contacto::create($request->all());

        return redirect()->back()->with('success', '¡Tu mensaje fue enviado con éxito! Pronto te contactaremos.');
    }



    public function indexblog()
    {
        // Esto es lo ÚNICO que necesitas para que funcione ahora
        $posts = collect([
            (object)[
                'titulo'     => 'Tendencias en cerámica para el 2025',
                'slug'       => 'tendencias-2025',
                'imagen'     => 'img/blog/tendencias-2025.jpg',
                'extracto'   => 'Descubre los colores, acabados y texturas que marcarán la diferencia este año en decoración de interiores...',
                'created_at' => now()->subDays(7),
            ],
            (object)[
                'titulo'     => '¿Cómo elegir el piso perfecto para tu hogar?',
                'slug'       => 'elegir-piso-perfecto',
                'imagen'     => 'img/blog/como-elegir-piso.jpg',
                'extracto'   => 'Guía completa: resistencia, estética, mantenimiento y las mejores opciones según cada ambiente...',
                'created_at' => now()->subDays(14),
            ],
            (object)[
                'titulo'     => 'Mantenimiento fácil para tus cerámicas',
                'slug'       => 'mantenimiento-ceramica',
                'imagen'     => 'img/blog/mantenimiento-ceramica.jpg',
                'extracto'   => 'Trucos y productos que usan los profesionales para que tus pisos y paredes luzcan como nuevos por años...',
                'created_at' => now()->subDays(22),
            ],
        ]);

        return view('public.blog', compact('posts'));
    }

    // Detalle del artículo (para cuando hagas clic en "Leer más")
    public function showblog($slug)
    {
        // Cuando ya tengas modelo:
        // $post = Post::where('slug', $slug)->where('activo', 1)->firstOrFail();

        // Por ahora ejemplo estático:
        $post = (object)[
            'titulo' => 'Tendencias en cerámica para el 2025',
            'imagen' => 'img/blog/tendencias-2025.jpg',
            'contenido' => '<p>Aquí va todo el artículo completo...</p>',
            'created_at' => now()->subDays(7),
        ];

        return view('public.blog-detalle', compact('post'));
    }
}
