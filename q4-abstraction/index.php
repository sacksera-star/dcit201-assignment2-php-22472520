<?php
// Name: Agumbillah Ted Sacksera | Student ID: 22472520 | Question 04

require_once __DIR__ . '/exporters.php';

$rows = [
    ["Student ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["Student ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["Student ID" => "10000003", "Name" => "Esi Owusu", "Score" => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo "Saved to " . saveReport($exporter, $rows, "lab_scores") . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Lab Scores", $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
