<?php
declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save exported reports
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/' . $basename . '.' . $e->getFileExtension();

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

// Student score records
$students = [
    [
        'Student' => 'Noah',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student' => 'Kwame',
        'Course' => 'MATH 223',
        'Score' => 78
    ],
    [
        'Student' => 'Ama',
        'Course' => 'PHYS 241',
        'Score' => 92
    ]
];

$title = "Campus Shop Student Score Report";
$date = date('Y-m-d');

// Create exporters
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

// Export CSV
echo "===== CSV REPORT =====\n\n";

$csvReport = $csvExporter->export($students);

echo $csvReport . "\n\n";

// Export Markdown
echo "===== MARKDOWN REPORT =====\n\n";

$markdownReport = $markdownExporter->export($students);

echo $markdownReport . "\n\n";

// Save both reports
echo "===== SAVING REPORTS =====\n";

$csvPath = saveReport($csvExporter, $students, 'student_scores');

$markdownPath = saveReport($markdownExporter, $students, 'student_scores');

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " . $markdownPath . "\n";

// Test abstraction
echo "\n===== ABSTRACTION TEST =====\n";

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: "
        . $e->getMessage() . "\n";
}
