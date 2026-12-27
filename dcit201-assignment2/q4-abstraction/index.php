<?php
// Name: Alfred Kwame Awuah | Student ID: 22440315 | Question 4
declare(strict_types=1);

require __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '11111111', 'Name' => 'Ama Mensah', 'Score' => 88],
    ['ID' => '22222222', 'Name' => 'Kofi Boateng', 'Score' => 74],
    ['ID' => '33333333', 'Name' => 'Esi Owusu', 'Score' => 66],
];
foreach ([new CsvExporter('Lab Scores', '2026-12-27'), new MarkdownExporter('Lab Scores', '2026-12-27')] as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}
try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
