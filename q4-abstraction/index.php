<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 4: Abstraction - Testing Program

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/'
        . $basename . '.' . $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($rows));

    return $filePath;
}

echo "===== QUESTION 4: ABSTRACTION =====\n\n";

// Sample report data
$students = [
    [
        "Student ID" => "22457557",
        "Name" => "Adams Samira",
        "Programme" => "Computer Science"
    ],
    [
        "Student ID" => "22457558",
        "Name" => "Student Two",
        "Programme" => "Information Technology"
    ],
    [
        "Student ID" => "22457559",
        "Name" => "Student Three",
        "Programme" => "Computer Science"
    ]
];

$date = date("Y-m-d");

// Create both exporters
$csvExporter = new CsvExporter("Student Report", $date);
$markdownExporter = new MarkdownExporter("Student Report", $date);

// Display CSV export
echo "===== CSV EXPORT =====\n";
echo $csvExporter->export($students) . "\n";

// Display Markdown export
echo "===== MARKDOWN EXPORT =====\n";
echo $markdownExporter->export($students) . "\n";

// Save both reports
echo "===== SAVING REPORTS =====\n";

$csvPath = saveReport($csvExporter, $students, "student_report");
$markdownPath = saveReport($markdownExporter, $students, "student_report");

echo "CSV report saved to: " . $csvPath . "\n";
echo "Markdown report saved to: " . $markdownPath . "\n\n";

// Demonstrate that the abstract class cannot be instantiated
echo "===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $e) {
    echo "Instantiation rejected: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETE =====\n";
