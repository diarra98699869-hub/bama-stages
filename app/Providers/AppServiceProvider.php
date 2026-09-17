<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Aucune surcharge de la vérification email.
        // L'inscription fonctionne sans blocage par vérification.
    }
}
