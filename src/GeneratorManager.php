<?php

namespace Lingb\Generators;

class GeneratorManager
{
    protected array $generators = [
        'repository' => Generators\RepositoryGenerator::class,
        'service'    => Generators\ServiceGenerator::class,
    ];

    public function generate($layers, $name): void
    {
        foreach ($layers as $layer) {
            if (isset($this->generators[$layer])) {
                (new $this->generators[$layer]($name))->generate();
            }
        }
    }
}
