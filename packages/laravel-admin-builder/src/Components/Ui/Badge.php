<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Badge Component - Reusable badge for status indicators and labels.
 *
 * Supports:
 * - Multiple colors (primary, secondary, success, danger, warning, info)
 * - Variants (filled, outline, light)
 * - Sizes (sm, md, lg)
 * - Dismissible option
 * - Icon support
 *
 * @package App\View\Components\Panel\Ui
 */
class Badge extends Component
{
    /**
     * Badge text content.
     *
     * @var string
     */
    public string $text;

    /**
     * Badge color type.
     *
     * @var string
     */
    public string $type;

    /**
     * Badge size.
     *
     * @var string
     */
    public string $size;

    /**
     * Badge variant.
     *
     * @var string
     */
    public string $variant;

    /**
     * Whether the badge is dismissible.
     *
     * @var bool
     */
    public bool $dismissible;

    /**
     * Icon class name.
     *
     * @var string|null
     */
    public ?string $icon;

    /**
     * Create a new badge component instance.
     *
     * @param string $text
     * @param string $type
     * @param string $size
     * @param string $variant
     * @param bool $dismissible
     * @param string|null $icon
     */
    public function __construct(
        string $text = '',
        string $type = 'primary',
        string $size = 'md',
        string $variant = 'filled',
        bool $dismissible = false,
        ?string $icon = null
    ) {
        $this->text = $text;
        $this->type = $type;
        $this->size = $size;
        $this->variant = $variant;
        $this->dismissible = $dismissible;
        $this->icon = $icon;
    }

    /**
     * Generate the CSS classes for the badge.
     *
     * @return string
     */
    public function getClasses(): string
    {
        $classes = ['inline-flex items-center font-medium'];

        // Size classes
        $sizes = [
            'sm' => 'px-2 py-0.5 text-xs gap-1',
            'md' => 'px-2.5 py-1 text-sm gap-1.5',
            'lg' => 'px-3 py-1.5 text-base gap-2',
        ];
        $classes[] = $sizes[$this->size] ?? $sizes['md'];

        // Variant and type classes
        $variants = [
            'filled' => [
                'primary' => 'bg-blue-100 text-blue-800',
                'secondary' => 'bg-gray-100 text-gray-800',
                'success' => 'bg-green-100 text-green-800',
                'danger' => 'bg-red-100 text-red-800',
                'warning' => 'bg-yellow-100 text-yellow-800',
                'info' => 'bg-cyan-100 text-cyan-800',
            ],
            'outline' => [
                'primary' => 'border border-blue-500 text-blue-700',
                'secondary' => 'border border-gray-500 text-gray-700',
                'success' => 'border border-green-500 text-green-700',
                'danger' => 'border border-red-500 text-red-700',
                'warning' => 'border border-yellow-500 text-yellow-700',
                'info' => 'border border-cyan-500 text-cyan-700',
            ],
            'light' => [
                'primary' => 'bg-blue-50 text-blue-700',
                'secondary' => 'bg-gray-50 text-gray-700',
                'success' => 'bg-green-50 text-green-700',
                'danger' => 'bg-red-50 text-red-700',
                'warning' => 'bg-yellow-50 text-yellow-700',
                'info' => 'bg-cyan-50 text-cyan-700',
            ],
        ];

        $classes[] = $variants[$this->variant][$this->type] ?? $variants['filled']['primary'];
        $classes[] = 'rounded-full';

        return implode(' ', $classes);
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.badge');
    }
}
