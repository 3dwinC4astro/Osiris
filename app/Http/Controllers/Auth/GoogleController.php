<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\GoogleAuthService;

class GoogleController extends Controller
{
    protected $googleAuthService;

    public function __construct(GoogleAuthService $googleAuthService)
    {
        $this->googleAuthService = $googleAuthService;
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user(); // Obtener usuario de Google
            $email = $googleUser->getEmail();

            // Verificar si el correo pertenece a @umariana.edu.co
            if (!str_ends_with($email, '@umariana.edu.co')) {
                return redirect('/')->with('error', 'Solo se permiten cuentas institucionales (@umariana.edu.co)');
            }

            // Verificar si el usuario está registrado en la base de datos
            $user = User::where('correo', $email)->first();
            if (!$user) {
                return redirect('/')->with('error', 'Tu cuenta no está registrada. Contacta al administrador.');
            }

            // Verificar si la cuenta está activa
            if ($user->estado === 0) {
                return redirect('/')->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
            }

            // Autenticar al usuario si pasa todas las verificaciones
            Auth::login($user);
            return redirect('/dashboard'); 

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Error al iniciar sesión: ' . $e->getMessage());
        }

        
    }


    public function logout(Request $request)
{
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Agrega esta línea para marcar que fue cierre por inactividad
    $request->session()->flash('session_expired', true);

    return redirect('/');
}

}
