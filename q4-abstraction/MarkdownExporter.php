<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "|";

        foreach ($columns as $column) {
            $header .= " --- |";
        }

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => (string) $value,
            $row
        )) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}