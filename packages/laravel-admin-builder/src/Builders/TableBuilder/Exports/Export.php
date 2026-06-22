<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Exports;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class Export
 *
 * Abstract base class responsible for exporting table data
 * into different formats such as XLSX, CSV, or PDF.
 *
 * Concrete exporters (ExcelExport, CsvExport, etc.) should extend this
 * class and implement the export() method.
 *
 * Features:
 * - Custom filename
 * - Column selection
 * - Column value formatting
 * - Optional headers
 * - Export title
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Exports
 */
abstract class Export
{
    /** @var string Base filename (without extension) */
    protected string $filename = 'export';

    /**
     * Exported columns.
     *
     * @var array
     */
    protected array $columns = [];

    /**
     * Column formatters.
     *
     * @var array<string, callable>
     */
    protected array $formatters = [];

    /** @var string Export format (xlsx|csv|pdf etc.) */
    public string $format = 'xlsx';

    /** @var bool Whether to include header row */
    protected bool $includeHeaders = true;

    /** @var string|null Export title */
    protected ?string $title = null;

    /**
     * Create a new Export instance.
     *
     * @param string|null $filename
     * @return static
     */
    public static function make(?string $filename = null): static
    {
        $instance = new static();

        if ($filename) {
            $instance->filename = $filename;
        }

        return $instance;
    }

    /**
     * Define export columns.
     *
     * @param array $columns
     * @return $this
     */
    public function columns(array $columns): self
    {
        $this->columns = $columns;

        return $this;
    }

    /**
     * Set export filename.
     *
     * @param string $filename
     * @return $this
     */
    public function filename(string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }

    /**
     * Set export format.
     *
     * Example: xlsx, csv, pdf
     *
     * @param string $format
     * @return $this
     */
    public function format(string $format): self
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Add formatter for a specific column.
     *
     * @param string $column
     * @param callable $callback
     * @return $this
     */
    public function formatColumn(string $column, callable $callback): self
    {
        $this->formatters[$column] = $callback;

        return $this;
    }

    /**
     * Disable header row in export.
     *
     * @return $this
     */
    public function withoutHeaders(): self
    {
        $this->includeHeaders = false;

        return $this;
    }

    /**
     * Set export title.
     *
     * @param string $title
     * @return $this
     */
    public function title(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get final export filename with timestamp.
     *
     * @return string
     */
    public function getFilename(): string
    {
        return $this->filename . '_' . now()->format('Y-m-d_H-i-s') . '.' . $this->format;
    }

    /**
     * Prepare export data from collection.
     *
     * Applies column formatters and optionally includes headers.
     *
     * @param Collection $data
     * @param array $columns
     * @return array<int, array<int, mixed>>
     */
    protected function prepareData(Collection $data, array $columns): array
    {
        $exportData = [];

        if ($this->includeHeaders) {
            $headers = [];

            foreach ($columns as $column) {
                $headers[] = $column->getLabel();
            }

            $exportData[] = $headers;
        }

        foreach ($data as $row) {
            $rowData = [];

            foreach ($columns as $column) {
                $value = $column->getValue($row);

                if (isset($this->formatters[$column->getName()])) {
                    $value = call_user_func(
                        $this->formatters[$column->getName()],
                        $value,
                        $row
                    );
                }

                $rowData[] = $value;
            }

            $exportData[] = $rowData;
        }

        return $exportData;
    }

    /**
     * Execute export and return downloadable response.
     *
     * @param mixed $query
     * @param array $columns
     * @return Response
     */
    abstract public function export($query, array $columns): Response;
}
