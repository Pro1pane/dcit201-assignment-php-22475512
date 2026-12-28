<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 4 - Abstraction   

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $file = fopen("php://temp", "r+");

        if ($file === false) {
            throw new RuntimeException("Could not create CSV line.");
        }

        fputcsv($file, $values);

        rewind($file);
        $line = stream_get_contents($file);
        fclose($file);

        return $line === false ? "" : $line;
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
