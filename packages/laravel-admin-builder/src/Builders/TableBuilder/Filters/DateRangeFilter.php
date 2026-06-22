<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;

/**
 * Class DateRangeFilter
 *
 * Date range filter with "from" and "to" inputs.
 *
 * This filter accepts an array value:
 *
 * [
 *     'from' => '2026-01-01',
 *     'to' => '2026-01-31',
 * ]
 *
 * Example:
 *
 * DateRangeFilter::make('created_at')
 *     ->label('Created Date')
 *     ->minDate('2026-01-01')
 *     ->maxDate('2026-12-31');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
class DateRangeFilter extends Filter
{
    /**
     * Expected date format.
     *
     * @var string
     */
    protected string $format = 'Y-m-d';

    /**
     * Minimum selectable date.
     *
     * @var mixed
     */
    protected mixed $minDate = null;

    /**
     * Maximum selectable date.
     *
     * @var mixed
     */
    protected mixed $maxDate = null;

    /**
     * Set the expected date format.
     */
    public function format(string $format): self
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Set the minimum selectable date.
     */
    public function minDate(mixed $date): self
    {
        $this->minDate = $date;

        return $this;
    }

    /**
     * Set the maximum selectable date.
     */
    public function maxDate(mixed $date): self
    {
        $this->maxDate = $date;

        return $this;
    }

    /**
     * Apply the date range condition to the query.
     */
    public function apply($query, $value): void
    {
        if (! is_array($value)) {
            return;
        }

        $from = $value['from'] ?? null;
        $to = $value['to'] ?? null;

        if (empty($from) && empty($to)) {
            return;
        }

        if (! empty($from)) {
            $query->where(
                $this->column,
                '>=',
                $this->parseDate($from)->startOfDay()
            );
        }

        if (! empty($to)) {
            $query->where(
                $this->column,
                '<=',
                $this->parseDate($to)->endOfDay()
            );
        }
    }

    /**
     * Render the date range filter UI.
     */
    public function render(string $tableId, mixed $currentValue = null): string
    {
        $value = is_array($currentValue)
            ? $currentValue
            : (is_array($this->defaultValue) ? $this->defaultValue : []);

        $from = $this->escape($value['from'] ?? '');
        $to = $this->escape($value['to'] ?? '');

        $name = $this->escape("filter_{$tableId}_{$this->name}");
        $label = $this->escape($this->label);

        $minAttr = $this->minDate
            ? 'min="' . $this->escape($this->formatDateForInput($this->minDate)) . '"'
            : '';

        $maxAttr = $this->maxDate
            ? 'max="' . $this->escape($this->formatDateForInput($this->maxDate)) . '"'
            : '';

        $helpHtml = $this->helpText
            ? '<p class="filter-help">' . $this->escape($this->helpText) . '</p>'
            : '';

        return <<<HTML
        <div class="filter-item">
            <label class="filter-label">{$label}</label>
            <div class="date-range-inputs">
                <input type="date"
                       name="{$name}[from]"
                       value="{$from}"
                       placeholder="From"
                       class="filter-input"
                       {$minAttr}
                       {$maxAttr}>
                <span class="date-separator">to</span>
                <input type="date"
                       name="{$name}[to]"
                       value="{$to}"
                       placeholder="To"
                       class="filter-input"
                       {$minAttr}
                       {$maxAttr}>
            </div>
            {$helpHtml}
        </div>
        HTML;
    }

    /**
     * Parse a date using the configured format.
     *
     * @throws InvalidFormatException
     */
    protected function parseDate(string $date): Carbon
    {
        return Carbon::createFromFormat($this->format, $date);
    }

    /**
     * Format date values for HTML date inputs.
     */
    protected function formatDateForInput(mixed $date): string
    {
        if ($date instanceof Carbon) {
            return $date->format('Y-m-d');
        }

        return Carbon::parse($date)->format('Y-m-d');
    }

    /**
     * Escape output for safe HTML rendering.
     */
    protected function escape(mixed $value): string
    {
        return e((string) $value);
    }
}
