<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Correo por la API de Gmail con la cuenta de Workspace del colegio (MAIL_MAILER=gmail)
        \Illuminate\Support\Facades\Mail::extend('gmail', fn () => new \App\Mail\GmailApiTransport());
    }
}
