<?php

namespace Lingb\Generators\Generators;

class ServiceGenerator extends AbstractGenerator
{
    public function generate(): void
    {
        $repoDir = app_path('Services/' . $this->name);
        if (!is_dir($repoDir) && !mkdir($repoDir, 0777, true) && !is_dir($repoDir)) {
            throw new \RuntimeException(sprintf('Directory "%s" was not created', $repoDir));
        }

        $repoPath = app_path("Services/$this->name/{$this->name}Service.php");
        $iFacePath = app_path("Services/$this->name/{$this->name}ServiceInterface.php");

        // 生成 Service 文件
        if (!is_file($repoPath)) {
            $stub = file_get_contents(__DIR__ . '/../../stubs/service.stub');
            $content = str_replace('{{name}}', $this->name, $stub);
            file_put_contents($repoPath, $content, LOCK_EX);
        }

        // 生成 ServiceInterface 文件
        if (!is_file($iFacePath)) {
            $iFaceStub = file_get_contents(__DIR__ . '/../../stubs/service_interface.stub');
            file_put_contents($iFacePath, str_replace('{{name}}', $this->name, $iFaceStub), LOCK_EX);
        }

        $configPath = config_path('service_bindings.php');

        // 加载现有文件内容
        $content = file_get_contents($configPath);

        $interface = "App\\Services\\$this->name\\{$this->name}ServiceInterface";
        $implementation = "App\\Services\\$this->name\\{$this->name}Service";

        // 确保 use 语句存在
        $useBlock = "use {$interface};\nuse {$implementation};\n";

        // 检查 use 语句是否已存在
        if (!str_contains($content, "use {$interface};")) {
            $content = preg_replace('/<\?php\s*/', "<?php\n\n{$useBlock}", $content);
        }

        // 检查映射是否已存在
        $mappingLine = "    {$this->name}ServiceInterface::class => {$this->name}Service::class,";
        if (!str_contains($content, $mappingLine)) {
            // 在 return 里面追加
            $content = preg_replace(
                '/return\s*\[(.*?)];/s',
                "return [\n$1    {$this->name}ServiceInterface::class => {$this->name}Service::class,\n];",
                $content
            );
            file_put_contents($configPath, $content, LOCK_EX);
        }
    }
}
