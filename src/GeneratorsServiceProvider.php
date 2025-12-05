<?php

namespace Lingb\Generators;

use Illuminate\Support\ServiceProvider;

class GeneratorsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../stubs/repository_provider.stub' => app_path('Providers/RepositoryProvider.php'),
            __DIR__ . '/../stubs/service_provider.stub' => app_path('Providers/ServiceBindProvider.php'),
        ], 'repository-provider');

        $this->publishes([
            __DIR__ . '/../config/repositories.php' => config_path('repositories.php'),
            __DIR__ . '/../config/service_bindings.php' => config_path('service_bindings.php')
        ], 'repositories-config');
    }

    public function register()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                LayerMakeCommand::class,
                GenerateDtoBoCommand::class,
            ]);
        }
    }
}
