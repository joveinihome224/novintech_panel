<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

/**
 * Class BadgeColumn
 *
 * Displays the column value as a colored badge.
 *
 * This column type is useful for statuses, labels, or
 * categorical values (e.g., active, pending, failed).
 *
 * Features:
 * - Color mapping per value
 * - Multiple visual variants (filled, outline, light, solid)
 * - Optional icon support
 *
 * Example:
 *
 * BadgeColumn::make('status')
 *     ->colors([
 *         'active' => 'success',
 *         'pending' => 'warning',
 *         'blocked' => 'danger',
 *     ])
 *     ->variant('filled');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class BadgeColumn extends Column
{
    /**
     * Value-to-color mapping.
     *
     * Example:
     * [
     *   'active' => 'success',
     *   'pending' => 'warning'
     * ]
     *
     * @var array<string,string>
     */
    protected array $colors = [];

    /**
     * Default color when no mapping exists.
     *
     * @var string
     */
    protected string $defaultColor = 'gray';

    /**
     * Badge visual style.
     *
     * Available variants:
     * filled | outline | light | solid
     *
     * @var string
     */
    protected string $variant = 'filled';

    /**
     * Optional icon class rendered before the value.
     *
     * @var string|null
     */
    protected ?string $icon = null;

    /** Set value-to-color mapping */
    public function colors(array $colors): self
    {
        $this->colors = $colors;
        return $this;
    }

    /** Set the default badge color */
    public function defaultColor(string $color): self
    {
        $this->defaultColor = $color;
        return $this;
    }

    /** Set the badge variant */
    public function variant(string $variant): self
    {
        $this->variant = $variant;
        return $this;
    }

    /** Add an icon class to the badge */
    public function icon(string $icon): self
    {
        $this->icon = $icon;
        return $this;
    }

    /**
     * Build the CSS classes for the badge.
     *
     * @param string $color
     * @return string
     */
    protected function getBadgeClasses(string $color): string
    {
        $baseClasses = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';

        $variants = [
            'filled' => [
                'success' => 'bg-green-100 text-green-800',
                'danger' => 'bg-red-100 text-red-800',
                'warning' => 'bg-yellow-100 text-yellow-800',
                'info' => 'bg-blue-100 text-blue-800',
                'primary' => 'bg-indigo-100 text-indigo-800',
                'gray' => 'bg-gray-100 text-gray-800',
            ],
            'outline' => [
                'success' => 'border border-green-500 text-green-700',
                'danger' => 'border border-red-500 text-red-700',
                'warning' => 'border border-yellow-500 text-yellow-700',
                'info' => 'border border-blue-500 text-blue-700',
                'primary' => 'border border-indigo-500 text-indigo-700',
                'gray' => 'border border-gray-500 text-gray-700',
            ],
            'light' => [
                'success' => 'bg-green-50 text-green-700',
                'danger' => 'bg-red-50 text-red-700',
                'warning' => 'bg-yellow-50 text-yellow-700',
                'info' => 'bg-blue-50 text-blue-700',
                'primary' => 'bg-indigo-50 text-indigo-700',
                'gray' => 'bg-gray-50 text-gray-700',
            ],
            'solid' => [
                'success' => 'bg-green-600 text-white',
                'danger' => 'bg-red-600 text-white',
                'warning' => 'bg-yellow-600 text-white',
                'info' => 'bg-blue-600 text-white',
                'primary' => 'bg-indigo-600 text-white',
                'gray' => 'bg-gray-600 text-white',
            ],
        ];

        // Fallback to gray if color or variant is invalid
        $colorClass = $variants[$this->variant][$color] ?? $variants['filled']['gray'];

        return $baseClasses . ' ' . $colorClass;
    }

    /**
     * Render the badge for the given row.
     *
     * @param mixed $row
     * @return string
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        // Resolve color from mapping or fallback
        $color = $this->colors[$value] ?? $this->defaultColor;

        $classes = $this->getBadgeClasses($color);

        // Optional icon
        $iconHtml = $this->icon
            ? "<i class=\"{$this->icon}\"></i> "
            : '';

        return "<span class=\"{$classes}\">{$iconHtml}" . e($value ?? '-') . "</span>";
    }
}
