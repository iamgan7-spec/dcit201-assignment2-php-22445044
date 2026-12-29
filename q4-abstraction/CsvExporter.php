<?php
declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(function ($value) {
            $value = (string) $value;
            $value = str_replace('"', '""', $value);

            if (str_contains($value, ',') ||
                str_contains($value, '"') ||
                str_contains($value, "\n")) {
                $value = '"' . $value . '"';
            }

            return $value;
        }, array_values($row));

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
