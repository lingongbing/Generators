<?php

namespace Lingb\Generators;

use Illuminate\Console\Command;

class LayerMakeCommand extends Command
{
    protected $signature = 'make:layer {name} {--layers=repository,service}';
    protected $description = 'Generate code layers (Repository, Service, etc)';

    public function handle()
    {
        $name = $this->argument('name');
        $layers = explode(',', $this->option('layers'));
        (new GeneratorManager())->generate($layers, $name);
        $this->info("Generated layers: " . implode(', ', $layers));
    }
}
