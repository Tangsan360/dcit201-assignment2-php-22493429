

<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

$rows = [
    ['id' => '22493429', 'name' => 'Ama Mensah', 'course' => 'DCIT 201', 'score' => 88],
    ['id' => '22493510', 'name' => 'Kwame Boateng', 'course' => 'STAT 112', 'score' => 79],
    ['id' => '22493602', 'name' => 'Efua Darko', 'course' => 'DCIT 201', 'score' => 94],
];

/** @var Exportable[] $exporters */
$exporters = [
    new CsvExporter('DCIT 201 Scores'),
    new MarkdownExporter('DCIT 201 Scores'),
];

foreach ($exporters as $exporter) {
    echo "=== " . $exporter::class . " ===\n";
    echo $exporter->format($rows) . "\n";
    $path = $exporter->export($rows, 'scores_report');
    echo "Saved: {$path}\n\n";
}

try {
    new ReportExporter('Cannot Instantiate Directly');
} catch (Error $e) {
    echo "Expected failure caught: {$e->getMessage()}\n";
}