<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $data): string;

    public function getFileExtension(): string;
}
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $data): string
    {
        if (empty($data)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($data[0]);

        $output = $this->formatHeader($columns);

        foreach ($data as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($data));

        return $output;
    }
}
class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row)) . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;

        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $output .= "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |" . PHP_EOL;

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |" . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL .
            "**Total Records:** " . $count . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . "." . $exporter->getFileExtension();

    $filepath = $outputDirectory . "/" . $filename;

    file_put_contents($filepath, $exporter->export($rows));

    return $filepath;
}
// ==================================
// TEST PROGRAM - QUESTION 4
// ==================================

$rows = [
    [
        "Name" => "Ama Mensah",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Name" => "Kojo Asante",
        "Course" => "MATH 123",
        "Score" => 75
    ],
    [
        "Name" => "Akosua Owusu",
        "Course" => "CBAS 210",
        "Score" => 90
    ]
];

$csvExporter = new CsvExporter(
    "Student Report",
    date("Y-m-d")
);

$markdownExporter = new MarkdownExporter(
    "Student Report",
    date("Y-m-d")
);

$csvPath = saveReport($csvExporter, $rows, "student-report");

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student-report"
);

echo "CSV Report saved to: " . $csvPath . PHP_EOL;

echo "Markdown Report saved to: " . $markdownPath . PHP_EOL;

echo PHP_EOL . "Testing Abstract Class:" . PHP_EOL;

try {
    $report = new ReportExporter("Test", date("Y-m-d"));
} catch (Error $e) {
    echo "Abstract class protected: " . $e->getMessage() . PHP_EOL;
}