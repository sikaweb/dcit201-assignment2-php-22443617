<?php
// Name: Nana Kojo Sika Adu, Student ID: 22443617, Question 4
declare(strict_types=1);

require_once 'Reports.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 18],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 15],
    ['ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 19],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-29'),
    new MarkdownExporter('Lab Scores', '2026-12-29'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}