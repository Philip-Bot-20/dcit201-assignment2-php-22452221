<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create output directory.');
    }

    $safeBaseName = preg_replace('/[^A-Za-z0-9_-]/', '_', $basename);
    $filePath = $outputDirectory . '/' . $safeBaseName . '.' . $exporter->getFileExtension();
    $result = file_put_contents($filePath, $exporter->export($rows));

    if ($result === false) {
        throw new RuntimeException('Could not save report.');
    }

    return $filePath;
}
