<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    /**
     * Arahkan ke custom view agar tampilan login sesuai tema SIMLAB.
     */
    protected static string $view = 'filament.auth.login';
}
