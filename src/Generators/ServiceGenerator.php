<?php

namespace Lingb\Generators\Generators;

class ServiceGenerator extends AbstractGenerator
{
    public function generate(): void
    {
        $servicePath = app_path("Services/{$this->name}Service.php");
        if (!is_file($servicePath)) {
            $stub = file_get_contents(__DIR__ . '/../stubs/service.stub');
            $content = str_replace('{{name}}', $this->name, $stub);
            file_put_contents($servicePath, $content, LOCK_EX);
        }
    }
}
