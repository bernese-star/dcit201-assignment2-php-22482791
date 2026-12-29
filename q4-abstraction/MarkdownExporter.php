<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $header .= "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}