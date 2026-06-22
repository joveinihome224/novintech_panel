<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

/**
 * Class BooleanColumn
 *
 * Displays boolean-like values as icons or labels.
 *
 * This column is useful for fields such as:
 * - active / inactive
 * - verified / unverified
 * - enabled / disabled
 *
 * Features:
 * - Custom icons and colors
 * - Optional text labels instead of icons
 * - Configurable list of values considered "true"
 *
 * Example:
 *
 * BooleanColumn::make('is_active')
 *     ->true('✓', 'text-green-600')
 *     ->false('✗', 'text-red-600');
 *
 * BooleanColumn::make('verified')
 *     ->asLabels('Verified', 'Unverified');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class BooleanColumn extends Column
{
    /**
     * Icon displayed when the value is true.
     *
     * @var string
     */
    protected string $trueIcon = '✓';

    /**
     * Icon displayed when the value is false.
     *
     * @var string
     */
    protected string $falseIcon = '✗';

    /**
     * CSS class applied to the true icon.
     *
     * @var string
     */
    protected string $trueColor = 'text-green-600';

    /**
     * CSS class applied to the false icon.
     *
     * @var string
     */
    protected string $falseColor = 'text-red-600';

    /**
     * Optional text labels instead of icons.
     *
     * Example:
     * ['true' => 'Yes', 'false' => 'No']
     *
     * @var array<string,string>|null
     */
    protected ?array $labels = null;

    /**
     * Values that should be interpreted as true.
     *
     * @var array<int|string|bool>
     */
    protected array $trueValues = [
        1,
        '1',
        true,
        'true',
        'yes',
        'active',
        'verified'
    ];

    /**
     * Configure the icon and color used for true values.
     */
    public function true(string $icon, string $color = 'text-green-600'): self
    {
        $this->trueIcon = $icon;
        $this->trueColor = $color;

        return $this;
    }

    /**
     * Configure the icon and color used for false values.
     */
    public function false(string $icon, string $color = 'text-red-600'): self
    {
        $this->falseIcon = $icon;
        $this->falseColor = $color;

        return $this;
    }

    /**
     * Display text labels instead of icons.
     *
     * @param string $trueLabel
     * @param string $falseLabel
     */
    public function asLabels(string $trueLabel = 'Yes', string $falseLabel = 'No'): self
    {
        $this->labels = [
            'true' => $trueLabel,
            'false' => $falseLabel
        ];

        return $this;
    }

    /**
     * Define which values should be interpreted as true.
     *
     * @param array $values
     */
    public function trueValues(array $values): self
    {
        $this->trueValues = $values;

        return $this;
    }

    /**
     * Determine if the given value should be considered true.
     *
     * @param mixed $value
     */
    protected function isTrue($value): bool
    {
        return in_array($value, $this->trueValues, true);
    }

    /**
     * Render the boolean value for the given row.
     *
     * @param mixed $row
     * @return string
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        $isTrue = $this->isTrue($value);

        // If labels mode is enabled
        if ($this->labels) {
            return $isTrue
                ? $this->labels['true']
                : $this->labels['false'];
        }

        // Render icon representation
        if ($isTrue) {
            return "<span class=\"{$this->trueColor}\">{$this->trueIcon}</span>";
        }

        return "<span class=\"{$this->falseColor}\">{$this->falseIcon}</span>";
    }
}
