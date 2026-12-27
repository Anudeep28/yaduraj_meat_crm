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
        // Adds an "i" help icon + tooltip to Filament form fields (see App\Support\FieldHelp).
        \App\Support\FieldHelp::register();
    }
}
