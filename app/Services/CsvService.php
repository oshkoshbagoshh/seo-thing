<?php
namespace App\Services;

class CsvService
{
    public static function write(string $filePath, array $rows, array $headers = null): void
    {
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $f = fopen($filePath, 'w');
        if ($f === false) {
            throw new \RuntimeException('Unable to open CSV for writing: ' . $filePath);
        }
        if ($headers !== null) {
            fputcsv($f, $headers);
        }
        foreach ($rows as $row) {
            fputcsv($f, $row);
        }
        fclose($f);
    }

    public static function read(string $filePath): array
    {
        $f = fopen($filePath, 'r');
        if ($f === false) {
            throw new \RuntimeException('Unable to open CSV for reading: ' . $filePath);
        }
        $data = [];
        while (($row = fgetcsv($f)) !== false) {
            $data[] = $row;
        }
        fclose($f);
        return $data;
    }
}
