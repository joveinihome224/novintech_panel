<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Exports;

use Symfony\Component\HttpFoundation\Response;

/**
 * Class CsvExport
 *
 * Exports table data into a CSV file using streamed response.
 * This approach is memory efficient and suitable for large datasets.
 *
 * Example usage:
 * CsvExport::make('users')
 *     ->columns($columns)
 *     ->export($query, $columns);
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Exports
 */
class CsvExport extends Export
{
    /**
     * Execute export and return streamed CSV download.
     *
     * @param mixed $query   Eloquent/Query builder instance
     * @param array $columns Table column definitions
     *
     * @return Response
     */
    public function export($query, array $columns): Response
    {
        $data = $query->get();

        $exportData = $this->prepareData($data, $columns);

        $callback = function () use ($exportData) {
            $handle = fopen('php://output', 'w');

            foreach ($exportData as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $this->getFilename() . '"',
        ]);
    }
}
