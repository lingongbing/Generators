<?php

namespace Lingb\Generators;

use Doctrine\DBAL\Types\Type;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class GenerateDtoBoCommand extends Command
{
    protected $signature = 'make:dto-bo {model}
        {--table=}
        {--dto-namespace=App\\DTOs}
        {--bo-namespace=App\\BOs}';

    protected $description = 'Generate DTO and BO files from model name or table name (using Doctrine\DBAL for type analysis)';

    public function handle()
    {
        $modelName = $this->argument('model');
        $table = $this->option('table');

        $dtoNamespace = $this->option('dto-namespace');
        $boNamespace = $this->option('bo-namespace');

        // 目录准备
        foreach ([app_path('DTOs'), app_path('BOs')] as $dir) {
            if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $dir));
            }
        }

        // Model & 表
        $modelClass = "App\\Models\\{$modelName}";
        $modelFullClass = $modelClass;
        if (!class_exists($modelClass)) {
            $this->error("Model class {$modelClass} not found!");
            return;
        }
        $model = new $modelClass;
        $table = $table ?: $model->getTable();

        if (!Schema::hasTable($table)) {
            $this->error("Table '{$table}' not found!");
            return;
        }
        $typesMap = Type::getTypesMap();
        $typeNameMap = [
            'varchar' => 'string',
            'int' => 'integer',
            'tinyint' => 'integer',
            'timestamp' => 'string',
        ];

        $props = $dtoCtorBody = $toArrayBody = $toDTOBody = $boCtorBody = '';
        $columns = Schema::getColumns($table);
        foreach ($columns as $column) {
            $typeName = $column['type_name'];
            if (array_key_exists($typeName, $typeNameMap)) {
                $typeName = $typeNameMap[$typeName];
            }
            $type = new $typesMap[$typeName];
            $phpType = strtolower($type->getBindingType()->name);
            if ($phpType === 'integer') {
                $phpType = 'int';
            }
            $nullable = $column['nullable'] ? '?' : '';
            $propName = $column['name'];

            $props .= "    private {$nullable}{$phpType} \${$propName};\n";
            $dtoCtorBody .= "        \$this->{$propName} = \$data['{$propName}'] ?? null;\n";
            $boCtorBody .= "        \$this->{$propName} = \$model->{$propName};\n";
            $toArrayBody .= "            '{$propName}' => \$this->{$propName},\n";
            $toDTOBody .= "            '{$propName}' => \$this->{$propName},\n";
        }

        // 去掉最后的换行
        $props = rtrim($props, "\n");
        $dtoCtorBody = rtrim($dtoCtorBody, "\n");
        $toArrayBody = rtrim($toArrayBody, "\n");
        $boCtorBody = rtrim($boCtorBody, "\n");
        $toDTOBody = rtrim($toDTOBody, "\n");

        // DTO 生成
        $dtoStub = file_get_contents(__DIR__ . '/../stubs/dto.stub');
        $dtoContent = str_replace(
            ['{{namespace}}', '{{class}}', '{{properties}}', '{{constructorBody}}', '{{toArrayBody}}'],
            [$dtoNamespace, $modelName, $props, $dtoCtorBody, $toArrayBody],
            $dtoStub
        );
        $dtoPath = app_path("DTOs/{$modelName}DTO.php");
        file_put_contents($dtoPath, $dtoContent, LOCK_EX);

        // BO 生成
        $boStub = file_get_contents(__DIR__ . '/../stubs/bo.stub');
        $boContent = str_replace(
            [
                '{{namespace}}',
                '{{class}}',
                '{{properties}}',
                '{{dtoFullClass}}',
                '{{dtoClass}}',
                '{{modelFullClass}}',
                '{{modelClass}}',
                '{{constructorBody}}',
                '{{toDTOBody}}'
            ],
            [
                $boNamespace,
                $modelName,
                $props,
                "{$dtoNamespace}\\{$modelName}DTO",
                "{$modelName}DTO",
                $modelFullClass,
                $modelName,
                $boCtorBody,
                $toDTOBody
            ],
            $boStub
        );
        $boPath = app_path("BOs/{$modelName}BO.php");
        file_put_contents($boPath, $boContent, LOCK_EX);

        $this->info("DTO 生成成功: {$dtoPath}");
        $this->info("BO 生成成功: {$boPath}");
    }
}
