<?php

namespace App\Providers;

use App\Interfaces\IAnimalRepository;
use App\Repositories\EloquentAnimalRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\IRazaFactory;
use App\Factories\RazaFactory;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            IRazaFactory::class,
            RazaFactory::class
        );
        $this->app->bind(
            IAnimalRepository::class,
            EloquentAnimalRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}