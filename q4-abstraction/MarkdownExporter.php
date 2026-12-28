<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 4: Abstraction - Markdown Exporter

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => (string) $value,
            $row
        )) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\n**Total Records:** {$count}\n\n"
            . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
