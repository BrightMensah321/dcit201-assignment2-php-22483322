<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
