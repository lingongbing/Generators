<?php

namespace Lingb\Generators\Generators;

abstract class AbstractGenerator
{
    protected string $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function generate(): void;
}
