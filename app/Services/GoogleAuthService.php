<?php

namespace App\Services;

use App\Models\User;

class GoogleAuthService
{
    public function handleGoogleCallback($googleUser)
    {
        // Verifica si el correo tiene el dominio deseado
        if (strpos($googleUser->getEmail(), '@umariana.edu.co') !== false) {
            // Busca o crea el usuario en la base de datos
            return User::firstOrCreate([
                'correo' => $googleUser->getEmail(),
            ], [
                'nombres' => $googleUser->getName(),
                'apellidos' => '', // Ajusta esto si Google proporciona más datos
                'programa' => '',  // Ajusta según sea necesario
            ]);
        }

        return null; // O maneja el caso donde no se permite el acceso
    }
}
