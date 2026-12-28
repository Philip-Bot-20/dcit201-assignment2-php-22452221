<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->title . "\n" . implode(',', array_map([$this, 'escapeCsv'], $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'escapeCsv'], array_values($row)));
    }

    private function escapeCsv(mixed $value): string
    {
        $value = (string) $value;

        if (str_contains($value, ',') || str_contains($value, '"') ||
            str_contains($value, "\n") || str_contains($value, "\r")) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
