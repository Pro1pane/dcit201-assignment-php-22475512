<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512
// Question: 4 - Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

// Function to save reports
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0777, true) && !is_dir($folder)) {
            throw new RuntimeException("Could not create output folder.");
        }
    }

    $extension = $e->getFileExtension();
    $filePath = $folder . "/" . $basename . "." . $extension;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

// Student scores
$rows = [
    [
        "Student ID" => "22475512",
        "Name" => "Jonathan",
        "Score" => 85
    ],
    [
        "Student ID" => "22475513",
        "Name" => "Michael",
        "Score" => 78
    ],
    [
        "Student ID" => "22475514",
        "Name" => "Daniel",
        "Score" => 92
    ]
];

// Create exporters
$csvExporter = new CsvExporter(
    "DCIT201 Lab Scores",
    date("Y-m-d")
);

$markdownExporter = new MarkdownExporter(
    "DCIT201 Lab Scores",
    date("Y-m-d")
);

// Export CSV
echo "CSV REPORT\n";
echo "==========\n";

echo $csvExporter->export($rows);

// Export Markdown
echo "\nMARKDOWN REPORT\n";
echo "===============\n";

echo $markdownExporter->export($rows);

// Save both reports
echo "\nSAVING REPORTS\n";
echo "==============\n";

try {
    $csvPath = saveReport(
        $csvExporter,
        $rows,
        "lab-scores"
    );

    echo "CSV saved to: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        "lab-scores"
    );

    echo "Markdown saved to: " . $markdownPath . "\n";
} catch (RuntimeException $error) {
    echo "Error: " . $error->getMessage() . "\n";
}

// Test that ReportExporter is abstract
echo "\nABSTRACT CLASS TEST\n";
echo "===================\n";

try {
    $reflection = new ReflectionClass(ReportExporter::class);

    $test = $reflection->newInstance(
        "Test Report",
        date("Y-m-d")
    );
} catch (ReflectionException $error) {
    echo "Cannot instantiate ReportExporter: "
        . $error->getMessage() . "\n";
}
