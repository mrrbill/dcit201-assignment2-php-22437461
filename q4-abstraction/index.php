<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 4: Abstraction

declare(strict_types=1);


// Import all required files
require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "SaveReport.php";


// Student records
$students = [
    [
        "Name" => "Ama Mensah",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Name" => "Kofi Asante",
        "Course" => "DCIT 203",
        "Score" => 72
    ],
    [
        "Name" => "Abena Owusu",
        "Course" => "MATH 201",
        "Score" => 68
    ]
];


// Create exporters
$csv = new CsvExporter(
    "Student Academic Report",
    "2026-12-28"
);

$markdown = new MarkdownExporter(
    "Student Academic Report",
    "2026-12-28"
);


// Display CSV report
echo "========== CSV REPORT ==========\n\n";

echo $csv->export($students);


// Display Markdown report
echo "\n\n========== MARKDOWN REPORT ==========\n\n";

echo $markdown->export($students);


// Save both reports
echo "\n\n========== SAVING REPORTS ==========\n";

$csvPath = saveReport($csv, $students, "student_report");

$markdownPath = saveReport($markdown, $students, "student_report");

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " . $markdownPath . "\n";


// Test abstract class
echo "\n========== ABSTRACT CLASS TEST ==========\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );

} catch (Error $e) {

    echo "Error: " . $e->getMessage() . "\n";

}


