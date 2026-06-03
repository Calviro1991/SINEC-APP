<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.partials.navbar-bottom', function ($view) {
            $data = $view->getData();
            $view->with([
                'titulo'    => $data['titulo']    ?? 'Dashboard',
                'icone'     => $data['icone']     ?? null,
                'subtitulo' => $data['subtitulo'] ?? null,
                'acoes'     => $data['acoes']     ?? null,
                'trilha'    => $data['trilha']    ?? null,
            ]);
        });
    }
}
