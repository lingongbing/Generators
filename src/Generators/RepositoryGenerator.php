<?php

namespace Lingb\Generators\Generators;

class RepositoryGenerator extends AbstractGenerator
{
    public function generate(): void
    {
        $repoPath = app_path("Repositories/{$this->name}Repository.php");
        $iFacePath = app_path("Repositories/{$this->name}RepositoryInterface.php");

        // 生成 Repository 文件
        if (!is_file($repoPath)) {
            $stub = file_get_contents(__DIR__ . '/../stubs/repository.stub');
            $content = str_replace('{{name}}', $this->name, $stub);
            file_put_contents($repoPath, $content, LOCK_EX);
        }

        // 生成 RepositoryInterface 文件
        if (!is_file($iFacePath)) {
            $iFaceStub = file_get_contents(__DIR__ . '/../stubs/repository_interface.stub');
            file_put_contents($iFacePath, str_replace('{{name}}', $this->name, $iFaceStub), LOCK_EX);
        }

        // 1. 找到 RepositoryServiceProvider 的位置
        $providerPath = app_path('Providers/RepositoryServiceProvider.php');
        // 2. 读文件内容，找到 $repositories = [ ... ];

        // 3. 自动在数组内插入新的仓库名
        $newRepoLine = "    '{$this->name}',\n"; // 适合前面的循环结构
        $content = file_get_contents($providerPath);
        $content = preg_replace(
            '/(\$repositories\s*=\s*\[)([^]]*)]/',
            '$1$2' . $newRepoLine . ']',
            $content
        );
        file_put_contents($providerPath, $content, LOCK_EX);
    }
}
