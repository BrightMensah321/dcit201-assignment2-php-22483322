<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Lab Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Lab Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Esi Owusu', 'Lab Score' => 91],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';
$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '-- ' . get_class($exporter) . " --\n";
    echo $exporter->export($rows);
    $path = saveReport($exporter, $rows, 'lab-scores');
    echo 'Saved: output/' . basename($path) . "\n\n";
}

echo "-- Creating a ReportExporter directly --\n";
try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
