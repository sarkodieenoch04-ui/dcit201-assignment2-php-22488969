
declare(strict_types=1);

// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(string $content, string $filename): void
{
    $directory = 'output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $path = $directory . '/' . $filename;

    file_put_contents($path, $content);

    echo "Report saved to: " . $path . "\n";
}

$rows = [
    [
        'Student ID' => '22488969',
        'Name' => 'Sarkodie Enoch Ofori',
        'Score' => 85
    ],
    [
        'Student ID' => '22488970',
        'Name' => 'John Mensah',
        'Score' => 76
    ],
    [
        'Student ID' => '22488971',
        'Name' => 'Ama Boateng',
        'Score' => 92
    ]
];

$date = date('Y-m-d H:i:s');

$csvExporter = new CsvExporter('Student Scores Report', $date);
$markdownExporter = new MarkdownExporter('Student Scores Report', $date);

$csvReport = $csvExporter->export($rows);
$markdownReport = $markdownExporter->export($rows);

echo "===== CSV REPORT =====\n\n";
echo $csvReport . "\n\n";

echo "===== MARKDOWN REPORT =====\n\n";
echo $markdownReport . "\n\n";

echo "===== SAVING REPORTS =====\n";

saveReport($csvReport, 'student-scores.csv');
saveReport($markdownReport, 'student-scores.md');

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $test = new ReportExporter('Test Report', $date);
} catch (Error $error) {
    echo "Cannot instantiate ReportExporter: " . $error->getMessage() . "\n";
}

echo "\n===== TEST COMPLETE =====\n";