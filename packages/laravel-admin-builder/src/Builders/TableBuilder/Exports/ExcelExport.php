<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Exports;

use Symfony\Component\HttpFoundation\Response;

/**
 * Class ExcelExport
 *
 * Basic exporter that streams table data as a downloadable file.
 * Currently outputs CSV format using PHP streaming for memory efficiency.
 *
 * Suitable for large datasets since it avoids loading the entire file
 * into memory.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Exports
 */
class ExcelExport extends Export
{
    /**
     * Execute export and return streamed download response.
     *
     * @param mixed $query   Eloquent/Builder query instance
     * @param array $columns Table columns used for export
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
