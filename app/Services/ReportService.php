<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    /**
     * Stream a CSV export with UTF-8 BOM for Microsoft Excel compatibility.
     */
    public function exportCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        $sanitizedFilename = preg_replace('/[\\\\\/:\*\?"<>\|]/', '-', $filename);
        $sanitizedFilename = preg_replace('/\s+/', ' ', trim($sanitizedFilename));
        if (! str_ends_with(strtolower($sanitizedFilename), '.csv')) {
            $sanitizedFilename .= '.csv';
        }

        $callback = function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Excel support
            fwrite($handle, "\xEF\xBB\xBF");

            // Header row
            fputcsv($handle, $headers);

            // Data rows
            foreach ($rows as $row) {
                fputcsv($handle, (array) $row);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $sanitizedFilename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Sanitize a filename to be OS safe (Windows, macOS, Linux).
     */
    public function sanitizeFilename(string $name, string $extension = 'pdf'): string
    {
        $clean = preg_replace('/[\\\\\/:\*\?"<>\|]/', '-', $name);
        $clean = preg_replace('/\s+/', ' ', trim($clean));
        $ext = ltrim($extension, '.');

        return "{$clean}.{$ext}";
    }
}
