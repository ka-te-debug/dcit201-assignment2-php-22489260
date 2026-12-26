<?php
declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

require_once 'Exportable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

// Sample report data: 3 records
$rows = [
    [
        'Student ID' => '22489260',
        'Name' => 'Kate Anane',
        'Score' => 85
    ],
    [
        'Student ID' => '22489261',
        'Name' => 'Ama Mensah',
        'Score' => 78
    ],
    [
        'Student ID' => '22489262',
        'Name' => 'John Owusu',
        'Score' => 92
    ]
];

$today = date('Y-m-d');

// Create both exporters
$csvExporter = new CsvExporter('Student Report', $today);
$markdownExporter = new MarkdownExporter('Student Report', $today);

// Test CSV export
echo "===== CSV REPORT =====\n";

$csvContent = $csvExporter->export($rows);
echo $csvContent . PHP_EOL;

// Test Markdown export
echo "===== MARKDOWN REPORT =====\n";

$markdownContent = $markdownExporter->export($rows);
echo $markdownContent . PHP_EOL;

// Save both reports
echo "===== SAVING REPORTS =====\n";

try {
    $csvPath = saveReport($csvExporter, $rows, 'student-report');
    echo "CSV report saved to: " . $csvPath . PHP_EOL;

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        'student-report'
    );

    echo "Markdown report saved to: " . $markdownPath . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Saving error: " . $e->getMessage() . PHP_EOL;
}

// Test that the abstract class cannot be instantiated
echo "\n===== ABSTRACT CLASS TEST =====\n";

$reflection = new ReflectionClass(ReportExporter::class);
if ($reflection->isAbstract()) {
    echo "ReportExporter is abstract and cannot be instantiated." . PHP_EOL;
}

