<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

use Closure;

/**
 * Class MergedColumn
 *
 * Combines multiple columns into a single rendered column.
 *
 * Each original column remains a full Column instance and retains its own
 * configuration such as label, sortable state, formatting, and attributes.
 *
 * The merged column simply aggregates their values for display.
 *
 * Example:
 *
 * MergedColumn::make(TextColumn::make('first_name'), 'last_name')
 *
 * Output:
 * John Doe
 *
 * Custom template example:
 *
 * MergedColumn::make(TextColumn::make('first_name'), 'last_name')
 *     ->mergeUsing(fn ($values) => "{$values[0]} ({$values[1]})");
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class MergedColumn extends Column
{
    /**
     * The primary column that drives the merged column configuration.
     *
     * @var Column
     */
    protected Column $primaryColumn;

    /**
     * Names of additional columns to merge with the primary column.
     *
     * @var array<string>
     */
    protected array $mergedColumnNames = [];

    /**
     * Resolved column instances after table initialization.
     *
     * @var array<Column>|null
     */
    protected ?array $resolvedColumns = null;

    /**
     * Default separator used between merged values.
     *
     * @var string
     */
    protected string $separator = ' ';

    /**
     * Optional template callback for custom rendering.
     *
     * Signature:
     * function(array $values, mixed $row): string
     *
     * @var Closure|null
     */
    protected ?Closure $mergeTemplate = null;

    /**
     * Column names that exist only inside the merged column
     * and are not displayed separately in the table.
     *
     * @var array<string>
     */
    protected array $mergedOnlyColumnNames = [];

    /**
     * Create a merged column instance.
     *
     * The primary column provides the base configuration
     * (label, sortable state, formatting, attributes, etc.).
     */
    public static function create(Column $primaryColumn, string $secondColumnName, string $separator = ' '): self
    {
        $instance = new self();

        // Set properties based on primary column
        $instance->primaryColumn = $primaryColumn;
        $instance->name = $primaryColumn->getName();
        $instance->label = $primaryColumn->getLabel();
        $instance->mergedColumnNames = [$secondColumnName];
        $instance->separator = $separator;
        $instance->sortable = $primaryColumn->isSortable();
        $instance->searchable = $primaryColumn->isSearchable();
        $instance->format = $primaryColumn->format;
        $instance->attributes = $primaryColumn->attributes;

        return $instance;
    }

    /**
     * Add another column to be merged.
     */
    public function mergeWith(string $columnName, string $separator = ' '): self
    {
        $this->mergedColumnNames[] = $columnName;
        $this->separator = $separator;

        return $this;
    }

    /**
     * Define a custom merge template.
     *
     * The callback receives:
     * - array $values
     * - mixed $row
     */
    public function mergeUsing(callable $callback): self
    {
        $this->mergeTemplate = Closure::fromCallable($callback);

        return $this;
    }

    /**
     * Resolve column instances based on the table's column list.
     *
     * This method maps column names to actual Column objects and
     * determines which columns exist only inside the merged column.
     *
     * @throws \RuntimeException
     */
    public function resolveColumns(array $allColumns): void
    {
        if ($this->resolvedColumns !== null) {
            return;
        }

        $standaloneNames = [];

        foreach ($allColumns as $col) {
            if (!$col instanceof MergedColumn) {
                $standaloneNames[] = $col->getName();
            }
        }

        $this->resolvedColumns = [$this->primaryColumn];

        // ❌ این خط را حذف کنید (ستون اولیه نباید مخفی شود)
        // if (!in_array($this->primaryColumn->getName(), $standaloneNames)) {
        //     $this->mergedOnlyColumnNames[] = $this->primaryColumn->getName();
        // }

        foreach ($this->mergedColumnNames as $name) {
            $found = null;
            foreach ($allColumns as $col) {
                if ($col->getName() === $name) {
                    $found = $col;
                    break;
                }
            }

            if (!$found) {
                throw new \RuntimeException("Column '{$name}' not found for merge");
            }

            $this->resolvedColumns[] = $found;

            // ✅ ستون‌های ثانویه را برای مخفی‌سازی علامت‌گذاری کنید
            if (!in_array($name, $this->mergedOnlyColumnNames)) {
                $this->mergedOnlyColumnNames[] = $name;
            }
        }

        // تعیین sortable بودن ستون ترکیبی
        $this->sortable = false;
        foreach ($this->resolvedColumns as $col) {
            if ($col->isSortable()) {
                $this->sortable = true;
                break;
            }
        }
    }

    /**
     * Get column names that exist only inside the merged column.
     */
    public function getMergedOnlyColumnNames(): array
    {
        return $this->mergedOnlyColumnNames;
    }

    /**
     * Get resolved column instances.
     *
     * @return array<Column>
     */
    public function getResolvedColumns(): array
    {
        return $this->resolvedColumns ?? [];
    }

    /**
     * Override getLabel to return a combined label.
     *
     * @return string
     */
    public function getLabel(): string
    {
        $labels = $this->getColumnLabels();
        return implode(' / ', $labels);
    }

    /**
     * Get labels of merged columns.
     */
    public function getColumnLabels(): array
    {
        $labels = [];

        foreach ($this->getResolvedColumns() as $col) {
            $labels[] = $col->getLabel();
        }

        return $labels;
    }

    /**
     * Get sortable columns within the merged column.
     */
    public function getSortableColumns(): array
    {
        $sortable = [];

        foreach ($this->getResolvedColumns() as $col) {
            if ($col->isSortable()) {
                $sortable[] = [
                    'column' => $col->getName(),
                    'label' => $col->getLabel(),
                ];
            }
        }

        return $sortable;
    }

    /**
     * Build the merged value for a given row.
     */
    public function getMergedValue($row): string
    {
        $values = [];

        foreach ($this->getResolvedColumns() as $col) {
            $val = $col->getValue($row);

            $values[] = $val !== null && $val !== ''
                ? (string) $val
                : '';
        }

        // custom template rendering
        if ($this->mergeTemplate) {
            return call_user_func($this->mergeTemplate, $values, $row);
        }

        // default concatenation
        $filtered = array_filter($values, fn($v) => $v !== '');

        return implode($this->separator, $filtered);
    }

    /**
     * Render the merged column.
     */
    public function render($row): string
    {
        $value = $this->getMergedValue($row);

        if ($this->format) {
            $value = call_user_func($this->format, $value, $row);
        }

        return $value !== '' ? e($value) : '-';
    }
}
