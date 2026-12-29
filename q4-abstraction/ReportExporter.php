<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count .
            PHP_EOL . $this->stamp($this->date);
    }

final public function export(array $rows): string
{
    $columns = !empty($rows) ? array_keys($rows[0]) : [];

    $output = $this->formatHeader($columns) . PHP_EOL;

    foreach ($rows as $row) {
        $output .= $this->formatRow($row) . PHP_EOL;
    }

    $output .= $this->formatFooter(count($rows));

    return $output;
}
}