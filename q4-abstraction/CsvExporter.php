<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 4: Abstraction - CSV Exporter

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->title . "\n"
            . implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => (string) $value,
            $row
        )) . "\n";
    }

    protected function formatFooter(int $count): string
    {
        return "Total Records: {$count}\n"
            . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
