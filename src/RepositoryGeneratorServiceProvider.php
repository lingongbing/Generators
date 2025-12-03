<?php

namespace Lingb\Generators;

use Illuminate\Support\ServiceProvider;

class RepositoryGeneratorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__.'/../stubs/RepositoryProvider.stub' => app_path('Providers/RepositoryProvider.php'),
        ], 'repository-provider');

        if ($this->app->runningInConsole()) {
            $this->commands([
                LayerMakeCommand::class,
            ]);
        }
    }

    public function register()
    {
    }
}
