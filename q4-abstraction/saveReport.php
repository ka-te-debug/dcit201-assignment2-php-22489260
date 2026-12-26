<?php declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

require_once 'Exportable.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $filepath = $outputDirectory . '/' . $filename;

    $content = $exporter->export($rows);

    if (file_put_contents($filepath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return $filepath;
}
