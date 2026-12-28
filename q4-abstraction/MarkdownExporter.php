<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns)
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    // Without the blank line, Markdown would treat the footer as a table row.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
