<?php

namespace App\Helpers;

class CsvImportHelper
{
    /**
     * Deteksi pemisah CSV (koma, titik koma `;` dari Excel Indonesia, atau tab).
     */
    public static function detectDelimiter(string $filePath): string
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ',';
        }
        $firstLine = fgets($handle) ?: '';
        fclose($handle);

        $counts = [
            ','  => substr_count($firstLine, ','),
            ';'  => substr_count($firstLine, ';'),
            "\t" => substr_count($firstLine, "\t"),
        ];

        arsort($counts);
        $top = array_key_first($counts);

        return ($counts[$top] > 0) ? $top : ',';
    }

    /**
     * Normalisasi nama kolom header CSV (lowercase, hapus BOM, spasi/strip -> underscore).
     */
    public static function normalizeHeaders(array $headers): array
    {
        return array_map(function ($h) {
            $clean = preg_replace('/^\xEF\xBB\xBF/', '', (string) $h);
            $clean = strtolower(trim($clean));
            $clean = preg_replace('/[\s\-]+/', '_', $clean);
            return $clean;
        }, $headers);
    }

    /**
     * Ambil nilai kolom pertama yang cocok dari beberapa alias nama kolom.
     */
    public static function getByAliases(array $row, array $aliases, mixed $default = null): mixed
    {
        foreach ($aliases as $alias) {
            if (array_key_exists($alias, $row) && $row[$alias] !== null && trim((string) $row[$alias]) !== '') {
                return $row[$alias];
            }
        }
        return $default;
    }
}
