<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $headerLine = '| ' . implode(' | ', $columns) . ' |';
        $separatorLine = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . PHP_EOL . PHP_EOL . $headerLine . PHP_EOL . $separatorLine;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(static fn(mixed $value): string => (string) $value, array_values($row));

        return '| ' . implode(' | ', $cells) . ' |';
    }
}