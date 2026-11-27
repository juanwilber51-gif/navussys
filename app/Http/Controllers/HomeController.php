<?php
// Declara el namespace del controlador principal de la portada publica
namespace App\Http\Controllers;

// Importa el modelo Categoria para consultar los rubros disponibles
use App\Models\Categoria;
// Importa el modelo Sistema para consultar el catalogo de software
use App\Models\Sistema;
// Importa el modelo Pedido para registrar las cotizaciones recibidas
use App\Models\Pedido;
// Importa el modelo MensajeContacto para almacenar mensajes del formulario
use App\Models\MensajeContacto;
// Importa la clase Request para recibir y validar parametros HTTP
use Illuminate\Http\Request;
// Importa la clase JsonResponse para tipar respuestas JSON de la API
use Illuminate\Http\JsonResponse;
// Importa la clase View para tipar retornos de vistas Blade
use Illuminate\View\View;
// Importa el Facade Response para generar respuestas JSON sin advertencias de Intelephense
use Illuminate\Support\Facades\Response;

// Controlador principal que gestiona la portada publica y procesa solicitudes de clientes
class HomeController extends Controller
{
    // Metodo que renderiza la portada publica con sistemas, categorias y estadisticas
    public function index(Request $request): View
    {
        // Obtiene el parametro de filtro por categoria enviado en la URL
        $cat    = $request->get('cat', '');
        // Obtiene el termino de busqueda textual enviado por el usuario
        $search = $request->get('q', '');
        // Obtiene el criterio de orden seleccionado por el usuario
        $order  = $request->get('order', 'destacado');

        // Inicializa la consulta Eloquent cargando la relacion categoria y filtrando activos
        $query = Sistema::with('categoria')->where('estado', true);

        // Aplica filtro por categoria si se envio un slug valido
        if (!empty($cat) && $cat !== 'todos') {
            // Filtra los sistemas cuya categoria coincida con el slug enviado
            $query->whereHas('categoria', function ($q) use ($cat) {
                // Compara el slug de la categoria con el parametro recibido
                $q->where('slug', $cat);
            });
        }

        // Aplica filtro por texto si el usuario ingreso un termino de busqueda
        if (!empty($search)) {
            // Agrupa las condiciones de busqueda con el operador OR
            $query->where(function ($q) use ($search) {
                // Busca coincidencia parcial en el nombre del sistema
                $q->where('nombre', 'like', "%{$search}%")
                  // O busca coincidencia en la descripcion corta del sistema
                  ->orWhere('descripcion_corta', 'like', "%{$search}%")
                  // O busca coincidencia en las tecnologias del sistema
                  ->orWhere('tecnologias', 'like', "%{$search}%");
            });
        }

        // Ordena por precio ascendente si el usuario selecciono ese criterio
        if ($order === 'precio_asc') {
            // Aplica orden ascendente por precio base
            $query->orderBy('precio_base', 'asc');
        // Ordena por precio descendente si el usuario selecciono ese criterio
        } elseif ($order === 'precio_desc') {
            // Aplica orden descendente por precio base
            $query->orderBy('precio_base', 'desc');
        // Ordena por los mas populares si el usuario selecciono ese criterio
        } elseif ($order === 'populares') {
            // Aplica orden descendente por cantidad de ventas o implementaciones
            $query->orderBy('ventas_count', 'desc');
        // Aplica el orden por defecto: destacados primero y luego los mas recientes
        } else {
            // Prioriza los sistemas destacados y entre iguales ordena por ID descendente
            $query->orderBy('destacado', 'desc')->orderBy('id', 'desc');
        }

        // Ejecuta la consulta y obtiene la coleccion final de sistemas filtrados
        $sistemas   = $query->get();
        // Obtiene todas las categorias activas ordenadas alfabeticamente para los filtros
        $categorias = Categoria::where('estado', true)->orderBy('nombre')->get();

        // Construye el arreglo de estadisticas globales del sitio para la vista
        $stats = [
            // Total de sistemas activos publicados en el catalogo
            'total_sistemas' => Sistema::where('estado', true)->count(),
            // Total de pedidos y cotizaciones registradas
            'total_pedidos'  => Pedido::count(),
            // Suma de ingresos de pedidos que no estan cancelados
            'total_ingresos' => (float) Pedido::where('estado', '!=', 'cancelado')->sum('precio_total'),
            // Total de mensajes recibidos en el formulario de contacto
            'total_mensajes' => MensajeContacto::count(),
        ];

        // Retorna la vista principal 'home' con todos los datos necesarios
        return view('home', compact('sistemas', 'categorias', 'stats'));
    }

    // Procesa y registra una cotizacion o pedido enviado mediante AJAX
    public function submitOrder(Request $request): JsonResponse
    {
        // Valida que los datos del formulario de cotizacion cumplan las reglas de negocio
        $validated = $request->validate([
            // El ID del sistema es obligatorio y debe existir en la tabla sistemas
            'sistema_id'       => 'required|exists:sistemas,id',
            // El nombre completo del cliente es obligatorio con 120 caracteres maximo
            'cliente_nombre'   => 'required|string|max:120',
            // El correo electronico del cliente debe tener formato valido
            'cliente_email'    => 'required|email|max:150',
            // El telefono o WhatsApp del cliente es obligatorio
            'cliente_telefono' => 'required|string|max:50',
            // El tipo de licencia seleccionado es opcional
            'tipo_licencia'    => 'nullable|string|max:50',
            // El tipo de comprobante es opcional (boleta, factura o cotizacion)
            'tipo_comprobante' => 'nullable|string|max:20',
            // El numero de documento DNI o RUC es opcional
            'documento_numero' => 'nullable|string|max:20',
            // La razon social para facturas es opcional
            'razon_social'     => 'nullable|string|max:150',
            // La direccion fiscal para facturas es opcional
            'direccion_fiscal' => 'nullable|string|max:255',
            // La lista de servicios adicionales es un array opcional
            'servicios'        => 'nullable|array',
            // El precio total cotizado es obligatorio y debe ser un numero
            'precio_total'     => 'required|numeric',
            // Las observaciones o notas adicionales son opcionales
            'observaciones'    => 'nullable|string',
        ]);

        // Convierte el array de servicios en texto separado por comas o asigna 'Ninguno'
        $serviciosTexto = !empty($validated['servicios']) ? implode(', ', $validated['servicios']) : 'Ninguno';
        // Determina el tipo de comprobante usando 'boleta' como valor por defecto
        $tipoComprobante = $validated['tipo_comprobante'] ?? 'boleta';

        // Crea y persiste el nuevo pedido en la base de datos con todos los datos validados
        $pedido = Pedido::create([
            // ID del sistema seleccionado por el cliente
            'sistema_id'            => $validated['sistema_id'],
            // Nombre completo del cliente que solicita la cotizacion
            'cliente_nombre'        => $validated['cliente_nombre'],
            // Correo electronico de contacto del cliente
            'cliente_email'         => $validated['cliente_email'],
            // Numero de telefono o WhatsApp del cliente
            'cliente_telefono'      => $validated['cliente_telefono'],
            // Tipo de licencia elegida por el cliente (comercial por defecto)
            'tipo_licencia'         => $validated['tipo_licencia'] ?? 'comercial',
            // Tipo de comprobante electronico solicitado
            'tipo_comprobante'      => $tipoComprobante,
            // Numero de documento de identidad o RUC del cliente
            'documento_numero'      => $validated['documento_numero'] ?? null,
            // Razon social del cliente para facturas empresariales
            'razon_social'          => $validated['razon_social'] ?? null,
            // Direccion fiscal del cliente para documentos tributarios
            'direccion_fiscal'      => $validated['direccion_fiscal'] ?? null,
            // Servicios adicionales seleccionados en formato de texto
            'servicios_adicionales' => $serviciosTexto,
            // Monto total de la cotizacion ingresado por el sistema
            'precio_total'          => $validated['precio_total'],
            // Estado inicial del pedido al momento de su registro
            'estado'                => 'pendiente',
            // Notas u observaciones adicionales del cliente
            'observaciones'         => $validated['observaciones'] ?? '',
        ]);

        // Determina el prefijo de la serie segun el tipo de comprobante seleccionado
        $seriePrefijo = ($tipoComprobante === 'factura') ? 'F001' : 'B001';
        // Genera el correlativo formateado a 6 digitos con el prefijo de la serie
        $serieCorrelativo = $seriePrefijo . '-' . str_pad($pedido->id, 6, '0', STR_PAD_LEFT);
        // Actualiza el pedido con la serie correlativa generada automaticamente
        $pedido->update(['serie_correlativo' => $serieCorrelativo]);

        // Incrementa el contador de ventas del sistema solicitado por el cliente
        Sistema::where('id', $validated['sistema_id'])->increment('ventas_count');

        // Busca el sistema vinculado para obtener su nombre comercial
        $sistema = Sistema::find($validated['sistema_id']);
        // Obtiene el nombre del sistema o asigna un valor por defecto si no existe
        $nombreSistema = $sistema ? $sistema->nombre : 'Sistema Web';
        // Genera el texto descriptivo del tipo de comprobante para el mensaje de WhatsApp
        $nombreComprobanteTexto = ($tipoComprobante === 'factura') ? 'Factura Electrónica' : 'Boleta de Venta Electrónica';

        // Construye el mensaje predeterminado que se abrira en la API de WhatsApp
        $whatsappText = "Hola Ing. Juan Wilber Supa Ttito (*NAVUSSYS*), solicito compra / cotización para el sistema:\n\n"
                      // Nombre del sistema solicitado
                      . "📌 *Sistema:* {$nombreSistema}\n"
                      // Tipo de licencia elegida por el cliente
                      . "📋 *Licencia:* " . ($validated['tipo_licencia'] ?? 'Comercial') . "\n"
                      // Comprobante generado con su serie correlativa
                      . "🧾 *Comprobante:* {$nombreComprobanteTexto} ({$serieCorrelativo})\n"
                      // Numero de documento si fue proporcionado por el cliente
                      . (!empty($validated['documento_numero']) ? "🪪 *Doc (DNI/RUC):* {$validated['documento_numero']}\n" : "")
                      // Lista de servicios adicionales seleccionados
                      . "➕ *Servicios:* {$serviciosTexto}\n"
                      // Monto total cotizado con formato monetario
                      . "💰 *Monto Estimado:* S/. " . number_format($validated['precio_total'], 2) . "\n"
                      // Nombre completo del cliente que realiza la solicitud
                      . "👤 *Cliente:* {$validated['cliente_nombre']}\n"
                      // Numero de telefono del cliente
                      . "📱 *Teléfono:* {$validated['cliente_telefono']}\n"
                      // Correo electronico del cliente
                      . "✉️ *Email:* {$validated['cliente_email']}\n"
                      // Observaciones o detalles adicionales si existen
                      . (!empty($validated['observaciones']) ? "📝 *Detalles:* {$validated['observaciones']}\n" : "")
                      // Pregunta de cierre para coordinar la demostracion y entrega
                      . "\n¿Podemos coordinar la demostración en vivo, comprobante y detalles de entrega?";

        // Genera el enlace directo a la API de WhatsApp con el numero oficial del negocio
        $whatsappUrl = 'https://wa.me/51935114974?text=' . rawurlencode($whatsappText);

        // Retorna la respuesta JSON de exito con los datos del pedido registrado
        return Response::json([
            // Indica que la operacion se completo sin errores
            'success'          => true,
            // Devuelve el ID asignado al nuevo pedido generado
            'order_id'         => $pedido->id,
            // Devuelve la serie correlativa asignada al comprobante
            'serie_correlativo'=> $serieCorrelativo,
            // Devuelve la URL de WhatsApp para redirigir al cliente de forma inmediata
            'whatsapp_url'     => $whatsappUrl,
            // Mensaje de confirmacion para mostrar al usuario en la notificacion
            'message'          => '¡Solicitud registrada con éxito! Te redirigiremos a WhatsApp para atención inmediata y entrega del comprobante.',
        ]);
    }

    // Procesa y guarda el mensaje enviado desde el formulario de contacto de la portada
    public function submitContact(Request $request): JsonResponse
    {
        // Valida los campos del formulario de contacto segun las reglas establecidas
        $validated = $request->validate([
            // El nombre completo del remitente es obligatorio con 120 caracteres maximo
            'nombre'  => 'required|string|max:120',
            // El correo electronico debe tener formato de email valido
            'email'   => 'required|email|max:150',
            // El telefono o WhatsApp del remitente es opcional
            'telefono'=> 'nullable|string|max:50',
            // El asunto del mensaje es opcional con 150 caracteres maximo
            'asunto'  => 'nullable|string|max:150',
            // El cuerpo del mensaje es obligatorio para registrar la consulta
            'mensaje' => 'required|string',
        ]);

        // Crea y persiste el mensaje de contacto en la tabla mensajes_contacto
        MensajeContacto::create($validated);

        // Retorna respuesta JSON de confirmacion al cliente tras el envio exitoso
        return Response::json([
            // Indica que el mensaje fue recibido y guardado correctamente
            'success' => true,
            // Mensaje de agradecimiento para mostrar en la notificacion del cliente
            'message' => '¡Gracias por contactar a NAVUSSYS! El Ing. Juan Wilber responderá a la brevedad posible.',
        ]);
    }

    // Devuelve los detalles de un sistema en formato JSON para el modal de detalles
    public function getSistemaJson(Request $request): JsonResponse
    {
        // Convierte a entero el parametro ID recibido desde la solicitud AJAX
        $id = (int) $request->get('id', 0);
        // Busca el sistema con su categoria relacionada usando el ID proporcionado
        $sistema = Sistema::with('categoria')->find($id);

        // Verifica si el sistema fue encontrado en la base de datos
        if (!$sistema) {
            // Retorna error 404 si el sistema no existe en la base de datos
            return Response::json([
                // Indica que la consulta no fue exitosa
                'success' => false,
                // Mensaje de error descriptivo para el cliente
                'message' => 'Sistema no encontrado',
            ], 404);
        }

        // Convierte el modelo Eloquent a un arreglo asociativo para la respuesta JSON
        $data = $sistema->toArray();
        // Agrega el nombre de la categoria al arreglo o usa 'General' por defecto
        $data['categoria_nombre'] = $sistema->categoria ? $sistema->categoria->nombre : 'General';

        // Retorna la respuesta JSON con el exito y los datos completos del sistema
        return Response::json([
            // Indica que la consulta fue exitosa
            'success' => true,
            // Envia la informacion estructurada del sistema al cliente
            'sistema' => $data,
        ]);
    }
}
