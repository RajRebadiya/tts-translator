<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\TranslatorService;

class TranslationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TranslatorService::class, function ($app) {
            return new TranslatorService();
        });
    }

    public function boot(): void
    {
        //
    }
}