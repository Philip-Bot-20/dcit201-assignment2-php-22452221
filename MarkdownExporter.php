<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . "\n\n";
        $header .= '| ' . implode(' | ', array_map([$this, 'escapeMarkdown'], $columns)) . " |\n";
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map([$this, 'escapeMarkdown'], array_values($row))) . ' |';
    }

    private function escapeMarkdown(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n**Records:** " . $count . '  ' . "\n\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
