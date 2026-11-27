<?php
// Declara el namespace del controlador del panel de administracion
namespace App\Http\Controllers;

// Importa el modelo Sistema para administrar el catalogo de software
use App\Models\Sistema;
// Importa el modelo Categoria para clasificar los sistemas por rubro
use App\Models\Categoria;
// Importa el modelo Pedido para la gestion de cotizaciones y pedidos
use App\Models\Pedido;
// Importa el modelo MensajeContacto para visualizar consultas de clientes
use App\Models\MensajeContacto;
// Importa la clase Request para recibir datos HTTP entrantes
use Illuminate\Http\Request;
// Importa la clase RedirectResponse para tipar retornos de redireccion
use Illuminate\Http\RedirectResponse;
// Importa la clase View para tipar retornos de vistas Blade
use Illuminate\View\View;
// Importa la clase Str para manipulacion de cadenas y generacion de slugs
use Illuminate\Support\Str;
// Importa el Facade Response para generar descargas y respuestas tipadas
use Illuminate\Support\Facades\Response;
// Importa la clase BinaryFileResponse para tipar correctamente la descarga de archivos
use Symfony\Component\HttpFoundation\BinaryFileResponse;

// Controlador encargado de la gestion administrativa del sistema NAVUSSYS
class AdminDashboardController extends Controller
{
    // Renderiza la vista principal del panel administrativo con metricas y colecciones
    public function index(): View
    {
        // Agrupa las metricas globales en un arreglo asociativo para pasar a la vista
        $stats = [
            // Cuenta los sistemas con estado activo en el catalogo
            'total_sistemas' => Sistema::where('estado', true)->count(),
            // Cuenta la cantidad total de pedidos registrados
            'total_pedidos'  => Pedido::count(),
            // Suma los montos de todos los pedidos que no estan cancelados
            'total_ingresos' => (float) Pedido::where('estado', '!=', 'cancelado')->sum('precio_total'),
            // Cuenta la cantidad total de mensajes de contacto recibidos
            'total_mensajes' => MensajeContacto::count(),
        ];

        // Obtiene todos los sistemas con su categoria en orden descendente por ID
        $sistemas   = Sistema::with('categoria')->orderBy('id', 'desc')->get();
        // Obtiene todas las categorias disponibles ordenadas alfabeticamente
        $categorias = Categoria::orderBy('nombre')->get();
        // Obtiene todos los pedidos junto a los datos del sistema vinculado
        $pedidos    = Pedido::with('sistema')->orderBy('id', 'desc')->get();
        // Obtiene todos los mensajes de contacto ordenados del mas reciente al mas antiguo
        $mensajes   = MensajeContacto::orderBy('id', 'desc')->get();

        // Retorna la vista del dashboard enviando todas las variables necesarias
        return view('admin.dashboard', compact('stats', 'sistemas', 'categorias', 'pedidos', 'mensajes'));
    }

    // Registra un nuevo sistema web en la base de datos desde el formulario del panel
    public function storeSistema(Request $request): RedirectResponse
    {
        // Valida que los campos del formulario de creacion cumplan las reglas definidas
        $validated = $request->validate([
            // La categoria debe corresponder a un ID existente en la tabla categorias
            'categoria_id'        => 'required|exists:categorias,id',
            // El nombre comercial del sistema es obligatorio y tiene 150 caracteres maximos
            'nombre'              => 'required|string|max:150',
            // La descripcion corta es obligatoria con un maximo de 255 caracteres
            'descripcion_corta'   => 'required|string|max:255',
            // La descripcion larga es obligatoria para el modal de detalles del sistema
            'descripcion_larga'   => 'required|string',
            // El precio comercial base debe ser un numero mayor o igual a cero
            'precio_base'         => 'required|numeric|min:0',
            // El precio del codigo fuente debe ser un numero mayor o igual a cero
            'precio_codigo_fuente'=> 'required|numeric|min:0',
            // El campo de tecnologias es obligatorio con maximo 255 caracteres
            'tecnologias'         => 'required|string|max:255',
            // Las caracteristicas del sistema son obligatorias
            'caracteristicas'     => 'required|string',
            // La URL de demostracion interactiva es opcional
            'demo_url'            => 'nullable|string|max:255',
            // El campo destacado es opcional y de tipo booleano
            'destacado'           => 'nullable|boolean',
        ]);

        // Genera automaticamente el slug URL-amigable a partir del nombre comercial
        $validated['slug']      = Str::slug($validated['nombre']);
        // Establece si el sistema sera marcado como destacado segun el checkbox
        $validated['destacado'] = $request->has('destacado');
        // Asigna estado activo al nuevo sistema por defecto
        $validated['estado']    = true;
        // Asigna la imagen banner estandar para el sistema creado
        $validated['imagen']    = 'assets/images/pos_banner.jpg';

        // Crea y persiste el nuevo sistema en la base de datos
        Sistema::create($validated);

        // Redirige al panel de administracion con un mensaje de sesion indicando creacion exitosa
        return redirect()->route('admin.dashboard')->with('msg', 'created');
    }

    // Actualiza los datos de un sistema existente en el catalogo desde el panel de edicion
    public function updateSistema(Request $request): RedirectResponse
    {
        // Valida los datos del formulario de edicion
        $validated = $request->validate([
            // El ID del sistema debe existir previamente en la base de datos
            'id'                  => 'required|exists:sistemas,id',
            // La categoria actualizada debe existir en la tabla categorias
            'categoria_id'        => 'required|exists:categorias,id',
            // Nombre comercial del sistema con maximo 150 caracteres
            'nombre'              => 'required|string|max:150',
            // Descripcion corta actualizada del sistema
            'descripcion_corta'   => 'required|string|max:255',
            // Descripcion completa actualizada del sistema
            'descripcion_larga'   => 'required|string',
            // Precio comercial actualizado de la licencia
            'precio_base'         => 'required|numeric|min:0',
            // Precio actualizado del codigo fuente
            'precio_codigo_fuente'=> 'required|numeric|min:0',
            // Lista de tecnologias actualizada del sistema
            'tecnologias'         => 'required|string|max:255',
            // Lista de funcionalidades y modulos actualizados
            'caracteristicas'     => 'required|string',
            // URL de demostracion actualizada, puede ser nula
            'demo_url'            => 'nullable|string|max:255',
            // Estado activo o inactivo del sistema
            'estado'              => 'required|boolean',
        ]);

        // Busca el sistema por su clave primaria o lanza excepcion 404 si no existe
        $sistema = Sistema::findOrFail($validated['id']);
        // Regenera el slug amigable con el nuevo nombre del sistema
        $validated['slug'] = Str::slug($validated['nombre']);
        // Aplica la actualizacion de todos los campos validados en el modelo
        $sistema->update($validated);

        // Redirige al panel de administracion con confirmacion de actualizacion exitosa
        return redirect()->route('admin.dashboard')->with('msg', 'updated');
    }

    // Elimina un sistema del catalogo de software de forma permanente
    public function deleteSistema(int $id): RedirectResponse
    {
        // Busca el sistema por su ID o lanza excepcion 404 si no existe
        $sistema = Sistema::findOrFail($id);
        // Ejecuta la eliminacion definitiva del registro en la base de datos
        $sistema->delete();

        // Redirige al panel de administracion con confirmacion de eliminacion exitosa
        return redirect()->route('admin.dashboard')->with('msg', 'deleted');
    }

    // Actualiza el estado de atencion de una solicitud de pedido o cotizacion
    public function updatePedidoEstado(Request $request): RedirectResponse
    {
        // Valida el ID del pedido y el nuevo estado a asignar
        $validated = $request->validate([
            // El ID del pedido debe existir en la tabla pedidos
            'id'     => 'required|exists:pedidos,id',
            // El estado debe ser uno de los valores validos del flujo de atencion
            'estado' => 'required|string|in:pendiente,en_proceso,completado,cancelado',
        ]);

        // Encuentra el pedido por su ID o lanza error 404 si no existe
        $pedido = Pedido::findOrFail($validated['id']);
        // Actualiza unicamente el campo estado del pedido seleccionado
        $pedido->update(['estado' => $validated['estado']]);

        // Redirige al panel con confirmacion del cambio de estado aplicado
        return redirect()->route('admin.dashboard')->with('msg', 'status_updated');
    }

    // Genera y muestra la Boleta o Factura Electronica oficial de un pedido
    public function verComprobante(Request $request, int $id): View
    {
        // Busca el pedido junto a los datos del sistema vinculado o lanza 404
        $pedido = Pedido::with('sistema')->findOrFail($id);

        // Permite alternar entre boleta o factura mediante el parametro GET tipo
        if ($request->has('tipo') && in_array($request->get('tipo'), ['boleta', 'factura'])) {
            // Obtiene el nuevo tipo de comprobante desde el parametro GET
            $tipoNuevo = $request->get('tipo');
            // Determina el prefijo de la serie segun el tipo de comprobante seleccionado
            $seriePrefijo = ($tipoNuevo === 'factura') ? 'F001' : 'B001';
            // Genera el correlativo formateado con el prefijo y el ID del pedido
            $serieCorrelativo = $seriePrefijo . '-' . str_pad($pedido->id, 6, '0', STR_PAD_LEFT);
            // Actualiza el pedido con el nuevo tipo y correlativo en la base de datos
            $pedido->update([
                // Asigna el nuevo tipo de comprobante seleccionado
                'tipo_comprobante'  => $tipoNuevo,
                // Asigna la nueva serie correlativa generada
                'serie_correlativo' => $serieCorrelativo,
            ]);
        }

        // Define la informacion fiscal oficial del emisor NAVUSSYS
        $emisor = [
            // Nombre comercial del negocio emisor
            'empresa'   => 'NAVUSSYS - Software & Soluciones Web',
            // Nombre del desarrollador y titular del RUC
            'titular'   => 'Ing. Juan Wilber Supa Ttito',
            // Numero de RUC del emisor para documentos fiscales
            'ruc'       => '10729485123',
            // Domicilio fiscal del emisor
            'direccion' => 'Avenida Grau con Calle 2 de Mayo, Cusco - Perú',
            // Numero de telefono y WhatsApp oficial del emisor
            'telefono'  => '+51 935114974',
            // Correo electronico corporativo del emisor
            'email'     => 'juanwilber51@gmail.com',
        ];

        // Retorna la vista imprimible del comprobante electronico con los datos del pedido
        return view('admin.comprobante', compact('pedido', 'emisor'));
    }

    // Procesa y entrega la descarga del documento formal en formato Word APA 7ma Edicion
    public function downloadDoc(): BinaryFileResponse
    {
        // Define la ruta absoluta al documento Word ubicado en la carpeta docs del proyecto
        $filePath = base_path('docs/NAVUSSYS_Informe_Final_APA7.docx');

        // Verifica si el archivo ya existe fisicamente en el servidor
        if (!file_exists($filePath)) {
            // Si el archivo no existe, ejecuta el script generador de la documentacion
            require_once base_path('generate_documentation_docx.php');
        }

        // Descarga el archivo Word estableciendo las cabeceras MIME correctas para .docx
        return Response::download($filePath, 'NAVUSSYS_Informe_Final_APA7.docx', [
            // Cabecera de tipo MIME para documentos OpenXML de Microsoft Word
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }
}
