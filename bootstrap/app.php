<?php
// Configuracion principal de la aplicacion en Laravel 12
use Illuminate\Foundation\Application;
// Importa la configuracion de excepciones
use Illuminate\Foundation\Configuration\Exceptions;
// Importa la configuracion de middlewares
use Illuminate\Foundation\Configuration\Middleware;

// Configura y retorna la instancia de la aplicacion
return Application::configure(basePath: dirname(__DIR__))
    // Registra las rutas web, consola y health check
    ->withRouting(
        web: __DIR__.'/../routes/web.php', // Rutas web del sistema
        commands: __DIR__.'/../routes/console.php', // Comandos Artisan
        health: '/up', // Ruta de comprobacion de estado
    )
    // Configura los middlewares del ciclo de vida HTTP
    ->withMiddleware(function (Middleware $middleware) {
        // Exonera de validacion estricta de CSRF los endpoints publicos para evitar errores de expiracion
        $middleware->validateCsrfTokens(except: [
            'contact/submit', // Envio de formulario de contacto
            'order/submit', // Envio de solicitud de cotizacion o pedido
        ]);
        // Redirige a los usuarios segun su estado de autenticacion
        $middleware->redirectTo(
            guests: '/admin/login', // Invitados al login privado
            users: '/admin/dashboard' // Administrador autenticado al panel
        );
    })
    // Configura el manejador de excepciones
    ->withExceptions(function (Exceptions $exceptions) {
        // Manejo personalizado de excepciones si es requerido
    })->create(); // Crea la aplicacion
