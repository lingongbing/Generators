<?php

namespace Lingb\Generators;

use Illuminate\Console\Command;

class LayerMakeCommand extends Command
{
    protected $signature = 'make:layer {name} {--layers=repository,service}';
    protected $description = '生成Repository、Service类';

    public function handle()
    {
        $name = $this->argument('name');
        $layers = explode(',', $this->option('layers'));
        (new GeneratorManager())->generate($layers, $name);
        $this->info("Generated layers: " . implode(', ', $layers));
    }
}
