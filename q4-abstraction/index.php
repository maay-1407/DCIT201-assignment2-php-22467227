<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$scores = [
    ['student_id' => '22467227', 'name' => 'Maay', 'lab1' => 18, 'lab2' => 19],
    ['student_id' => '22401145', 'name' => 'Kofi Mensah', 'lab1' => 16, 'lab2' => 17],
    ['student_id' => '22401892', 'name' => 'Ama Boateng', 'lab1' => 20, 'lab2' => 18],
];

$csvExporter = new CsvExporter('DCIT201 Lab Scores', '2026-12-14');
$mdExporter = new MarkdownExporter('DCIT201 Lab Scores', '2026-12-14');

echo $csvExporter->export($scores) . PHP_EOL . PHP_EOL;
echo $mdExporter->export($scores) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csvExporter, $scores, 'lab-scores');
$mdPath = saveReport($mdExporter, $scores, 'lab-scores');

echo 'Saved: ' . $csvPath . PHP_EOL;
echo 'Saved: ' . $mdPath . PHP_EOL;

try {
    $exporter = new ReportExporter('Test', '2026-12-14');
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}