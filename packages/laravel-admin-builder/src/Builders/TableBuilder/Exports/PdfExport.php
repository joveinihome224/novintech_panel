<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Exports;

use Symfony\Component\HttpFoundation\Response;

/**
 * Class PdfExport
 *
 * Handles exporting table data to a downloadable file.
 * Currently streams the prepared dataset as a CSV file
 * generated from the provided query and column configuration.
 *
 * The export is streamed directly to the output buffer in order
 * to avoid loading large datasets fully into memory.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Exports
 */
class PdfExport extends Export
{
    /**
     * Execute the export process and return a streamed response.
     *
     * This method retrieves the data from the given query, prepares it
     * according to the provided column definitions, and streams the result
     * as a CSV file for download.
     *
     * @param mixed $query   The query builder instance used to retrieve records.
     * @param array $columns The column definitions used to format the export data.
     *
     * @return Response A streamed HTTP response containing the exported CSV file.
     */
    public function export($query, array $columns): Response
    {
        // Retrieve dataset from the query
        $data = $query->get();

        // Transform the dataset based on the defined columns
        $exportData = $this->prepareData($data, $columns);

        // Stream the CSV output directly to the client
        $callback = function () use ($exportData) {
            $handle = fopen('php://output', 'w');

            foreach ($exportData as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        // Return streamed response with CSV headers
        return response()->stream($callback, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $this->getFilename() . '"',
        ]);
    }
}
