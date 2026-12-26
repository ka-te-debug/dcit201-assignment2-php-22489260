<?php declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

require_once __DIR__ . '/ReportExporter.php';
class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        );

        return implode(',', $values) . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
