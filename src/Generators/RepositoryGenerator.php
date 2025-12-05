<?php

namespace Lingb\Generators\Generators;

class RepositoryGenerator extends AbstractGenerator
{
    public function generate(): void
    {
        $repoDir = app_path('Repositories');
        if (!is_dir($repoDir) && !mkdir($repoDir, 0777, true) && !is_dir($repoDir)) {
            throw new \RuntimeException(sprintf('Directory "%s" was not created', $repoDir));
        }

        $repoPath = app_path("Repositories/{$this->name}Repository.php");
        $iFacePath = app_path("Repositories/{$this->name}RepositoryInterface.php");

        // 生成 Repository 文件
        if (!is_file($repoPath)) {
            $stub = file_get_contents(__DIR__ . '/../../stubs/repository.stub');
            $content = str_replace('{{name}}', $this->name, $stub);
            file_put_contents($repoPath, $content, LOCK_EX);
        }

        // 生成 RepositoryInterface 文件
        if (!is_file($iFacePath)) {
            $iFaceStub = file_get_contents(__DIR__ . '/../../stubs/repository_interface.stub');
            file_put_contents($iFacePath, str_replace('{{name}}', $this->name, $iFaceStub), LOCK_EX);
        }

        $configPath = config_path('repositories.php');

        // 加载现有文件内容
        $content = file_get_contents($configPath);

        $interface = "App\\Repositories\\{$this->name}RepositoryInterface";
        $implementation = "App\\Repositories\\{$this->name}Repository";

        // 确保 use 语句存在
        $useBlock = "use {$interface};\nuse {$implementation};\n";

        // 检查 use 语句是否已存在
        if (!str_contains($content, "use {$interface};")) {
            $content = preg_replace('/<\?php\s*/', "<?php\n\n{$useBlock}", $content);
        }

        // 检查映射是否已存在
        $mappingLine = "    {$this->name}RepositoryInterface::class => {$this->name}Repository::class,";
        if (!str_contains($content, $mappingLine)) {
            // 在 return 里面追加
            $content = preg_replace(
                '/return\s*\[(.*?)];/s',
                "return [\n$1    {$this->name}RepositoryInterface::class => {$this->name}Repository::class,\n];",
                $content
            );
            file_put_contents($configPath, $content, LOCK_EX);
        }
    }
}
