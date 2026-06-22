<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

/**
 * Class TextColumn
 *
 * Represents a basic text column in the table.
 *
 * This column renders plain text values retrieved from the row
 * and automatically escapes the output to prevent XSS attacks.
 *
 * If the value is null or empty, a fallback placeholder (`-`)
 * will be displayed.
 *
 * Example:
 *
 * TextColumn::make('name')
 *     ->label('User Name')
 *     ->sortable()
 *     ->searchable();
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class TextColumn extends Column
{
    /**
     * Render the column value for a given row.
     *
     * If escaping is enabled, the value will be escaped using `e()`.
     * If escaping is disabled (via `raw()`), the raw value will be returned.
     *
     * @param mixed $row The data row (model or array).
     * @return string The rendered HTML.
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        if ($value === null || $value === '') {
            return '-';
        }

        // If raw output is allowed, return the value without escaping.
        if (!$this->shouldEscape()) {
            return $value;
        }

        // Default: escape the value to prevent XSS.
        return e($value);
    }
}
