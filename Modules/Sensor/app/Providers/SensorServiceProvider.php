<?php

namespace Modules\Sensor\Providers;

use Illuminate\Support\ServiceProvider;

class SensorServiceProvider extends ServiceProvider
{
    protected string $name = 'Sensor';
    protected string $nameLower = 'sensor';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->name, 'resources/views'), $this->nameLower);
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
