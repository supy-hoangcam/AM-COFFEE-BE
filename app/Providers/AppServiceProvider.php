<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\EditorRepository;
use App\Repositories\Contracts\EditorRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $this->app->bind(
        //     EditorRepositoryInterface::class,
        //     EditorRepository::class
        // );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
