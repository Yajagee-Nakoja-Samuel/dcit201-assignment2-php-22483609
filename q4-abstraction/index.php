<?php
declare(strict_types=1);
// Yajagee Nakoja Samuel - 22483609 - Question 4

require_once __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '22483601', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '22483602', 'Name' => 'Kojo Boateng', 'Score' => 72],
    ['ID' => '22483603', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}