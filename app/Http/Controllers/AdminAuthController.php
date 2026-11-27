<?php
// Declara el namespace del controlador de autenticacion
namespace App\Http\Controllers;

// Importa la clase Request para manejar datos HTTP entrantes
use Illuminate\Http\Request;
// Importa la clase RedirectResponse para tipar retornos de redireccion
use Illuminate\Http\RedirectResponse;
// Importa la clase View para tipar retornos de vistas Blade
use Illuminate\View\View;
// Importa el Facade Auth para autenticar y gestionar sesiones de usuario
use Illuminate\Support\Facades\Auth;

// Controlador que gestiona el acceso y cierre de sesion del administrador
class AdminAuthController extends Controller
{
    // Muestra la vista del formulario de inicio de sesion del administrador
    public function showLogin(): View|RedirectResponse
    {
        // Verifica si el administrador ya tiene una sesion activa
        if (Auth::check()) {
            // Redirige directamente al panel de administracion si ya esta autenticado
            return redirect()->route('admin.dashboard');
        }

        // Renderiza y retorna la vista Blade del formulario de login
        return view('admin.login');
    }

    // Valida las credenciales e inicia la sesion del administrador
    public function login(Request $request): RedirectResponse
    {
        // Valida que los campos requeridos tengan formato correcto
        $credentials = $request->validate([
            // El correo electronico es obligatorio y debe tener formato valido
            'email'    => 'required|email',
            // La contrasena es obligatoria y de tipo texto
            'password' => 'required|string',
        ]);

        // Intenta autenticar al usuario con las credenciales validadas y recordar sesion
        if (Auth::attempt($credentials, true)) {
            // Regenera el ID de sesion para prevenir ataques de fijacion de sesion
            $request->session()->regenerate();

            // Redirige a la ruta solicitada o al dashboard por defecto
            return redirect()->intended(route('admin.dashboard'));
        }

        // Si la autenticacion falla, retorna con mensaje de error en el campo email
        return back()->withErrors([
            // Mensaje de error cuando las credenciales no coinciden
            'email' => 'Correo o contraseña incorrectos.',
        // Conserva unicamente el valor del campo email en el formulario
        ])->onlyInput('email');
    }

    // Cierra de manera segura la sesion activa del administrador
    public function logout(Request $request): RedirectResponse
    {
        // Termina la sesion del usuario autenticado en el guard web
        Auth::logout();

        // Invalida los datos de la sesion actual para limpiar toda la informacion guardada
        $request->session()->invalidate();

        // Genera un nuevo token CSRF para proteger los formularios futuros contra ataques
        $request->session()->regenerateToken();

        // Redirige al visitante hacia la portada publica del sitio
        return redirect()->route('home');
    }
}
