<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $path = $directory . '/' . $basename . '.' .
        $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}
echo "Testing Report Exporters:" . PHP_EOL;

$rows = [
    [
        "Student" => "Bernice",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student" => "Ama",
        "Course" => "DCIT 201",
        "Score" => 92
    ],
    [
        "Student" => "Kofi",
        "Course" => "DCIT 201",
        "Score" => 78
    ]
];

$csvExporter = new CsvExporter(
    "Student Lab Scores",
    "2026-12-26"
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-26"
);

echo PHP_EOL . "CSV Report:" . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL;

echo PHP_EOL . "Markdown Report:" . PHP_EOL;
echo $markdownExporter->export($rows) . PHP_EOL;

echo PHP_EOL . "Saving Reports:" . PHP_EOL;

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student_scores"
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . PHP_EOL;
echo "Markdown saved to: " . $markdownPath . PHP_EOL;

echo PHP_EOL . "Testing abstract class instantiation:" . PHP_EOL;

try {
    $report = new ReportExporter(
        "Student Lab Scores",
        "2026-12-26"
    );

    echo "ReportExporter instantiated successfully!" . PHP_EOL;

} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

