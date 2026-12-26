<?php declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;

        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |" . PHP_EOL;

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |" . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . "**Total records:** " . $count . PHP_EOL . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
