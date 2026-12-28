<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

echo "QUESTION 4: ABSTRACTION\n";
echo "=======================\n";

$rows = [
    ['Student ID' => '22452221', 'Name' => 'Philip Botchway', 'Course' => 'DCIT 201', 'Score' => 86],
    ['Student ID' => '22452222', 'Name' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 78],
    ['Student ID' => '22452223', 'Name' => 'Kojo Asare', 'Course' => 'DCIT 201', 'Score' => 91],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdownExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "\nCSV export:\n";
echo $csvExporter->export($rows) . PHP_EOL;

echo "\nMarkdown export:\n";
echo $markdownExporter->export($rows) . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, 'student-scores');
$markdownPath = saveReport($markdownExporter, $rows, 'student-scores');

echo "\nSaved files:\n";
echo $csvPath . PHP_EOL;
echo $markdownPath . PHP_EOL;

echo "\nTesting that the abstract ReportExporter cannot be instantiated:\n";
try {
    // Reflection demonstrates that the abstract class is not instantiable.
    $reflection = new ReflectionClass(ReportExporter::class);
    if (!$reflection->isInstantiable()) {
        throw new Error('Cannot instantiate abstract class ReportExporter.');
    }
} catch (Error $error) {
    echo 'Rejected: ' . $error->getMessage() . PHP_EOL;
}
