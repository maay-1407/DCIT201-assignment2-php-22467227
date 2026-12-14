<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filePath = $outputDir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}