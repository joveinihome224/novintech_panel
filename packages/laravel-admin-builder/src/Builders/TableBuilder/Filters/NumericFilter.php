<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

/**
 * Class NumericFilter
 *
 * Numeric filter supporting min/max range inputs and numeric comparisons.
 *
 * By default, this filter renders two number inputs:
 *
 * - min
 * - max
 *
 * and applies:
 *
 * - column >= min
 * - column <= max
 *
 * It also supports single-value filtering when a scalar value is passed
 * programmatically to apply().
 *
 * Example range usage:
 *
 * NumericFilter::make('price')
 *     ->label('Price')
 *     ->range(0, 1000)
 *     ->placeholders('Minimum price', 'Maximum price');
 *
 * Example integer usage:
 *
 * NumericFilter::make('stock')
 *     ->label('Stock')
 *     ->integer()
 *     ->min(0);
 *
 * Example scalar comparison usage:
 *
 * NumericFilter::make('views')
 *     ->operator('>=');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
class NumericFilter extends Filter
{
    /**
     * Minimum allowed numeric value.
     *
     * Used for both validation intent and rendered input min attributes.
     *
     * @var float|null
     */
    protected ?float $min = null;

    /**
     * Maximum allowed numeric value.
     *
     * Used for both validation intent and rendered input max attributes.
     *
     * @var float|null
     */
    protected ?float $max = null;

    /**
     * Whether values should be treated as integers.
     *
     * @var bool
     */
    protected bool $integer = false;

    /**
     * Placeholder text for the minimum input.
     *
     * @var string
     */
    protected string $minPlaceholder = 'Min';

    /**
     * Placeholder text for the maximum input.
     *
     * @var string
     */
    protected string $maxPlaceholder = 'Max';

    /**
     * Set the minimum allowed value.
     */
    public function min(int|float|string $min): self
    {
        $this->min = (float) $min;

        return $this;
    }

    /**
     * Set the maximum allowed value.
     */
    public function max(int|float|string $max): self
    {
        $this->max = (float) $max;

        return $this;
    }

    /**
     * Set both minimum and maximum allowed values.
     */
    public function range(int|float|string $min, int|float|string $max): self
    {
        $this->min = (float) $min;
        $this->max = (float) $max;

        return $this;
    }

    /**
     * Treat filter values as integers.
     */
    public function integer(bool $integer = true): self
    {
        $this->integer = $integer;

        return $this;
    }

    /**
     * Set placeholders for the min and max inputs.
     */
    public function placeholders(string $min, string $max): self
    {
        $this->minPlaceholder = $min;
        $this->maxPlaceholder = $max;

        return $this;
    }

    /**
     * Get the configured minimum value.
     */
    public function getMin(): ?float
    {
        return $this->min;
    }

    /**
     * Get the configured maximum value.
     */
    public function getMax(): ?float
    {
        return $this->max;
    }

    /**
     * Determine whether this filter uses integer values.
     */
    public function isInteger(): bool
    {
        return $this->integer;
    }

    /**
     * Get the minimum input placeholder.
     */
    public function getMinPlaceholder(): string
    {
        return $this->minPlaceholder;
    }

    /**
     * Get the maximum input placeholder.
     */
    public function getMaxPlaceholder(): string
    {
        return $this->maxPlaceholder;
    }

    /**
     * Apply the numeric filter to the query.
     *
     * Supported values:
     *
     * Range value:
     *
     * [
     *     'min' => 10,
     *     'max' => 100,
     * ]
     *
     * Scalar value:
     *
     * 50
     */
    public function apply($query, $value): void
    {
        if ($value === '' || $value === null) {
            return;
        }

        if (is_array($value)) {
            $this->applyRangeCondition($query, $value);

            return;
        }

        if (! is_numeric($value)) {
            return;
        }

        $numericValue = $this->normalizeNumber($value);

        match ($this->operator) {
            '>' => $query->where($this->column, '>', $numericValue),
            '>=' => $query->where($this->column, '>=', $numericValue),
            '<' => $query->where($this->column, '<', $numericValue),
            '<=' => $query->where($this->column, '<=', $numericValue),
            '!=' => $query->where($this->column, '!=', $numericValue),
            default => $query->where($this->column, '=', $numericValue),
        };
    }

    /**
     * Apply min/max range conditions to the query.
     */
    protected function applyRangeCondition($query, array $value): void
    {
        if (isset($value['min']) && $value['min'] !== '' && is_numeric($value['min'])) {
            $query->where(
                $this->column,
                '>=',
                $this->normalizeNumber($value['min'])
            );
        }

        if (isset($value['max']) && $value['max'] !== '' && is_numeric($value['max'])) {
            $query->where(
                $this->column,
                '<=',
                $this->normalizeNumber($value['max'])
            );
        }
    }

    /**
     * Convert a raw value to int or float depending on configuration.
     */
    protected function normalizeNumber(mixed $value): int|float
    {
        return $this->integer
            ? (int) $value
            : (float) $value;
    }

    /**
     * Render the numeric range filter UI.
     */
    public function render(string $tableId, mixed $currentValue = null): string
    {
        $value = is_array($currentValue)
            ? $currentValue
            : (is_array($this->defaultValue) ? $this->defaultValue : []);

        $name = $this->escape("filter_{$tableId}_{$this->name}");
        $label = $this->escape($this->label);

        $minValue = $this->escape($value['min'] ?? '');
        $maxValue = $this->escape($value['max'] ?? '');

        $minPlaceholder = $this->escape($this->minPlaceholder);
        $maxPlaceholder = $this->escape($this->maxPlaceholder);

        $step = $this->integer ? '1' : 'any';

        $minAttr = $this->min !== null
            ? 'min="' . $this->escape($this->formatNumber($this->min)) . '"'
            : '';

        $maxAttr = $this->max !== null
            ? 'max="' . $this->escape($this->formatNumber($this->max)) . '"'
            : '';

        $helpHtml = $this->helpText
            ? '<p class="filter-help">' . $this->escape($this->helpText) . '</p>'
            : '';

        return <<<HTML
        <div class="filter-item">
            <label class="filter-label">{$label}</label>
            <div class="numeric-range-inputs">
                <input type="number"
                       name="{$name}[min]"
                       value="{$minValue}"
                       placeholder="{$minPlaceholder}"
                       class="filter-input"
                       step="{$step}"
                       {$minAttr}
                       {$maxAttr}>
                <span class="range-separator">-</span>
                <input type="number"
                       name="{$name}[max]"
                       value="{$maxValue}"
                       placeholder="{$maxPlaceholder}"
                       class="filter-input"
                       step="{$step}"
                       {$minAttr}
                       {$maxAttr}>
            </div>
            {$helpHtml}
        </div>
        HTML;
    }

    /**
     * Format a numeric value for HTML attributes.
     */
    protected function formatNumber(float $value): string
    {
        if ($this->integer) {
            return (string) (int) $value;
        }

        return rtrim(rtrim((string) $value, '0'), '.');
    }

    /**
     * Escape output for safe HTML rendering.
     *
     * This helper should ideally live in the base Filter class
     * so all filters can reuse it consistently.
     */
    protected function escape(mixed $value): string
    {
        return e((string) $value);
    }

    /**
     * Convert filter configuration to array.
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'min' => $this->min,
            'max' => $this->max,
            'integer' => $this->integer,
            'minPlaceholder' => $this->minPlaceholder,
            'maxPlaceholder' => $this->maxPlaceholder,
        ]);
    }
}
