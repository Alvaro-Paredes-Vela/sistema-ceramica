# Cerámica Tu Hogar

Aplicación web para la venta y administración de productos cerámicos. El sistema incluye un catálogo público, registro de clientes, gestión de pedidos y comprobantes, administración de productos e inventario, y reportes para el personal.

## Tecnologías

- PHP 8.2 o superior
- Laravel 12
- MySQL (según la configuración de ejemplo en `.env.example`; la conexión se puede cambiar en `.env`)
- Blade, Vite y Tailwind CSS 4
- AdminLTE para la interfaz administrativa
- DomPDF para generar facturas en PDF

## Módulos principales

- **Tienda pública:** página de inicio, catálogo y detalle de productos.
- **Clientes:** registro, inicio y cierre de sesión, perfil y consulta de pedidos.
- **Pedidos y pagos:** cálculo de cantidades y precios, selección de pago por QR bancario, transferencia, efectivo en tienda o pago en línea con tarjeta, QR-SIMPLE o Tigo Money; carga de comprobantes cuando corresponde, seguimiento del pago y descarga de factura PDF.
- **Administración:** acceso del personal, gestión de empleados y clientes, productos y datos maestros (categorías, tipos de cerámica y medidas).
- **Inventario y reportes:** ingreso de stock, ventas del mes, productos más vendidos, pedidos por estado y alertas de stock bajo.
- **Contacto y blog:** formulario de contacto y páginas del blog.

## Estructura del proyecto

### Controladores

Hay **9 controladores de funcionalidad** en `app/Http/Controllers/`. También existe `Controller.php`, la clase base de Laravel.

| Controlador | Responsabilidad principal |
| --- | --- |
| `ClienteController` | Acceso, registro, perfil y operaciones de clientes. |
| `EmpleadoController` | Acceso del personal y gestión administrativa de empleados y clientes. |
| `ProductoController` | Catálogo público, detalle de productos, contacto y blog. |
| `ProductoAdminController` | Administración de productos e ingreso de stock. |
| `PedidoController` | Cálculo, creación, consulta, confirmación, procesamiento del pago y factura de pedidos. |
| `PedidoAdminController` | Consulta, aprobación y rechazo de pedidos. |
| `LibelulaCallbackController` | Recibe avisos de la pasarela Libélula y solicita verificar el pago. |
| `MaestrosController` | Gestión de categorías, tipos de cerámica y medidas. |
| `InventarioController` | Consultas de inventario y reportes. |

Las rutas web están definidas en `routes/web.php`.

### Modelos

Hay **10 modelos** en `app/Models/`:

| Modelo | Uso |
| --- | --- |
| `Categoria` | Categorías de productos. |
| `Cliente` | Datos de clientes y relación con sus pedidos. |
| `DetallePedido` | Productos, cantidades y precios asociados a un pedido. |
| `Empleado` | Datos y credenciales del personal. |
| `Inventario` | Stock actual, mínimo y total vendido por producto. |
| `Medida` | Dimensiones de los productos en centímetros. |
| `Pedido` | Datos, estado, importes y cliente de un pedido. |
| `Producto` | Catálogo, precio, presentación y clasificación de productos. |
| `TipoCeramica` | Tipos de cerámica. |
| `User` | Usuario estándar de Laravel. |

### Pagos

La lógica de pago está en `app/Services/Pago/`. `PagoService` coordina las opciones y `PagoStrategy` define el contrato compartido. Hay cuatro estrategias: `PagoQRStrategy`, `PagoTransferenciaStrategy`, `PagoEfectivoStrategy` y `PagoTarjetaStrategy`. QR bancario y transferencia requieren comprobante; el efectivo se confirma manualmente en tienda.

El pago en línea se integra con **Libélula**: redirige al cliente a la pasarela para pagar con tarjeta, QR-SIMPLE o Tigo Money y luego verifica el resultado antes de aprobar el pedido. La aplicación consulta `POST /rest/deuda/consultar_pagos` usando el rango desde la creación del pedido hasta la consulta, y correlaciona el `id_transaccion` exacto. Solo aprueba y descuenta stock cuando Libélula devuelve ese pago y su `monto_pagado` cubre el total. El aviso `GET /libelula/callback` identifica la transacción, pero no se toma por sí solo como confirmación. La ruta coincide con el [manual API publicado por Libélula](https://libelula.bo/).

Las estrategias habilitadas se configuran en `config/pagos.php`; las opciones de la pasarela están en `config/libelula.php`. Configura en el `.env` local, sin publicar sus valores, `LIBELULA_APPKEY`, `LIBELULA_BASE_URL`, `LIBELULA_TIMEOUT`, `LIBELULA_EMAIL_DEFECTO`, `LIBELULA_CALLBACK_URL` y, solo si Libélula te indicó una ruta distinta, `LIBELULA_CONSULTA_PATH`. La URL de callback debe ser accesible públicamente para que Libélula pueda llamarla. Los datos para QR bancario, transferencia y efectivo se ajustan mediante `PAGO_BANCO`, `PAGO_TIPO_CUENTA`, `PAGO_CUENTA`, `PAGO_TITULAR`, `PAGO_TIENDA_DIRECCION` y `PAGO_TIENDA_HORARIO`.

### Base de datos

Las migraciones de `database/migrations/` definen **17 tablas en 14 archivos de migración**. Las migraciones recientes agregan `metodo_pago` y los datos de transacción de Libélula (`libelula_id_transaccion`, `libelula_url` y `factura_url`) a `pedidos`; también permiten que `qr_image` sea nulo. Las tablas de negocio son:

| Tabla | Contenido |
| --- | --- |
| `clientes` | Información de contacto y perfil del cliente. |
| `empleados` | Credenciales, datos personales y cargo del empleado. |
| `categorias` | Categorías de productos. |
| `tipo_ceramicas` | Tipos de cerámica. |
| `medidas` | Ancho y largo en centímetros. |
| `productos` | Nombre, precio por caja, piezas por caja, imagen, estado y referencias a categoría, tipo y medida. |
| `pedidos` | Cliente, empleado opcional, área, total, método de pago, datos de transacción/factura de Libélula, imágenes, estado y fechas. |
| `detalle_pedidos` | Productos, cantidad de cajas y precio por caja de cada pedido. |
| `inventarios` | Stock actual, stock mínimo y total vendido por producto. |

Las tablas de soporte creadas por las migraciones estándar de Laravel son `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` y `failed_jobs`.

Relaciones principales: un cliente puede tener varios pedidos; un pedido pertenece a un cliente y puede tener un empleado responsable y varios detalles; cada detalle corresponde a un producto; y los productos se relacionan con una categoría, un tipo de cerámica, una medida y un registro de inventario.

El nombre de base de datos configurado como ejemplo es `ceramica_tu_hogar`. La configuración real de conexión debe establecerse en el archivo local `.env`.

### Vistas

Hay **41 archivos Blade** en `resources/views/`: 22 vistas administrativas, 17 públicas, `welcome.blade.php` y una plantilla de correo.

**Administración — 22 vistas (`resources/views/admin/`):**

- `Auth/login.blade.php`, `Auth/register.blade.php`
- `Productos/create.blade.php`, `Productos/edit.blade.php`, `Productos/index.blade.php`
- `clientes/create.blade.php`, `clientes/edit.blade.php`, `clientes/lista.blade.php`, `clientes/show.blade.php`
- `empleados/edit.blade.php`, `empleados/lista.blade.php`
- `index.blade.php`
- `maestros/categorias.blade.php`, `maestros/medidas.blade.php`, `maestros/tipos.blade.php`
- `pedidos/aprobados.blade.php`, `pedidos/pendientes.blade.php`, `pedidos/rechazados.blade.php`
- `reportes/pedidos-estado.blade.php`, `reportes/stock-bajo.blade.php`, `reportes/top-productos.blade.php`, `reportes/ventas-mes.blade.php`

**Públicas — 17 vistas (`resources/views/Public/`):**

- `Auth/login.blade.php`, `Auth/register.blade.php`
- `blog.blade.php`, `calcular.blade.php`, `contactar.blade.php`, `factura-pdf.blade.php`
- `home.blade.php`, `mi-perfil.blade.php`, `pedido-espera.blade.php`, `pedido.blade.php`
- `productos.blade.php`, `resumen.blade.php`
- `pagos/_comprobante.blade.php`, `pagos/efectivo.blade.php`, `pagos/qr.blade.php`, `pagos/tarjeta.blade.php`, `pagos/transferencia.blade.php`

**Otras:** `welcome.blade.php` y la plantilla de correo `emails/contactar.blade.php`.

## Instalación y ejecución

1. Instala las dependencias de PHP y JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Crea `.env` a partir de `.env.example` y configura la base de datos:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows puedes copiar `.env.example` manualmente como `.env`.

3. Crea la base de datos indicada en `.env` y ejecuta las migraciones:

   ```bash
   php artisan migrate --seed
   ```

4. Inicia la aplicación y Vite en terminales separadas:

   ```bash
   php artisan serve
   npm run dev
   ```

Para generar los recursos de frontend para producción, ejecuta `npm run build`.

## Pruebas

Ejecuta la suite de pruebas de Laravel con:

```bash
php artisan test
```

## Directorios importantes

- `app/Http/Controllers/`: controladores.
- `app/Models/`: modelos Eloquent.
- `app/Services/Pago/`: servicios y estrategias de pago.
- `config/pagos.php`: métodos de pago habilitados y sus opciones.
- `config/libelula.php`: configuración de la integración de pagos en línea.
- `database/migrations/`: definición y evolución del esquema.
- `database/seeders/`: datos iniciales; el seeder actual crea un usuario de prueba.
- `resources/views/`: vistas Blade y plantilla de correo.
- `routes/web.php`: rutas de la aplicación.
- `public/`: punto de entrada y archivos públicos.
