<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;

class UpdateLastLogin
{
    public function handle(Login $event)
    {
        $user = $event->user;
        if (method_exists($user, 'save')) {
            $user->ultimo_acceso = now();
            $user->save();
        }
    }
}

