<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 4 - Abstraction   
abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nTotal records: " . $count . "\n"
            . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $columns = [];

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
