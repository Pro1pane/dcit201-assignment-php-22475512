<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 4 - Abstraction   

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        if (count($columns) === 0) {
            return $output;
        }

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|"
            . implode("|", array_fill(0, count($columns), " --- "))
            . "|\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                ["|", "\r", "\n"],
                ["\\|", " ", " "],
                (string) $value
            ),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
