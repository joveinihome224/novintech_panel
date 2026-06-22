<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Button Component - Reusable button with multiple variants, sizes, and states.
 *
 * Supports:
 * - Solid, outline, and ghost variants
 * - Multiple colors (primary, secondary, success, danger, warning, info)
 * - Sizes (xs, sm, md, lg)
 * - Loading and disabled states
 * - Icon support (left or right)
 * - Link mode (renders as <a> tag)
 *
 * @package App\View\Components\Panel\Ui
 */
class Button extends Component
{
    /**
     * Button text content.
     *
     * @var string
     */
    public string $text;

    /**
     * Button color type.
     *
     * @var string
     */
    public string $type;

    /**
     * Button size.
     *
     * @var string
     */
    public string $size;

    /**
     * Button variant.
     *
     * @var string
     */
    public string $variant;

    /**
     * Whether the button is disabled.
     *
     * @var bool
     */
    public bool $disabled;

    /**
     * Whether the button shows a loading spinner.
     *
     * @var bool
     */
    public bool $loading;

    /**
     * Icon class name.
     *
     * @var string|null
     */
    public ?string $icon;

    /**
     * Icon position.
     *
     * @var string
     */
    public string $iconPosition;

    /**
     * Whether the button takes full width.
     *
     * @var bool
     */
    public bool $fullWidth;

    /**
     * Whether the button has rounded corners.
     *
     * @var bool
     */
    public bool $rounded;

    /**
     * URL for link mode.
     *
     * @var string|null
     */
    public ?string $href;

    /**
     * Link target.
     *
     * @var string
     */
    public string $target;

    /**
     * HTML button type.
     *
     * @var string
     */
    public string $buttonType;

    /**
     * Create a new button component instance.
     *
     * @param string $text
     * @param string $type
     * @param string $size
     * @param string $variant
     * @param bool $disabled
     * @param bool $loading
     * @param string|null $icon
     * @param string $iconPosition
     * @param bool $fullWidth
     * @param bool $rounded
     * @param string|null $href
     * @param string $target
     * @param string $buttonType
     */
    public function __construct(
        string $text = '',
        string $type = 'primary',
        string $size = 'md',
        string $variant = 'solid',
        bool $disabled = false,
        bool $loading = false,
        ?string $icon = null,
        string $iconPosition = 'left',
        bool $fullWidth = false,
        bool $rounded = false,
        ?string $href = null,
        string $target = '_self',
        string $buttonType = 'button'
    ) {
        $this->text = $text;
        $this->type = $type;
        $this->size = $size;
        $this->variant = $variant;
        $this->disabled = $disabled;
        $this->loading = $loading;
        $this->icon = $icon;
        $this->iconPosition = $iconPosition;
        $this->fullWidth = $fullWidth;
        $this->rounded = $rounded;
        $this->href = $href;
        $this->target = $target;
        $this->buttonType = $buttonType;
    }

    /**
     * Generate the CSS classes for the button.
     *
     * @return string
     */
    public function getClasses(): string
    {
        $classes = [];

        // Base classes
        $classes[] = 'inline-flex items-center justify-center font-medium transition-colors';
        $classes[] = 'focus:outline-none focus:ring-2 focus:ring-offset-2';

        // Variant and type classes
        $variants = [
            'solid' => [
                'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
                'secondary' => 'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500',
                'success' => 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500',
                'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
                'warning' => 'bg-yellow-500 text-white hover:bg-yellow-600 focus:ring-yellow-400',
                'info' => 'bg-cyan-500 text-white hover:bg-cyan-600 focus:ring-cyan-400',
            ],
            'outline' => [
                'primary' => 'border border-blue-600 text-blue-600 hover:bg-blue-50 focus:ring-blue-500',
                'secondary' => 'border border-gray-600 text-gray-600 hover:bg-gray-50 focus:ring-gray-500',
                'success' => 'border border-green-600 text-green-600 hover:bg-green-50 focus:ring-green-500',
                'danger' => 'border border-red-600 text-red-600 hover:bg-red-50 focus:ring-red-500',
                'warning' => 'border border-yellow-500 text-yellow-600 hover:bg-yellow-50 focus:ring-yellow-400',
                'info' => 'border border-cyan-500 text-cyan-600 hover:bg-cyan-50 focus:ring-cyan-400',
            ],
            'ghost' => [
                'primary' => 'text-blue-600 hover:bg-blue-50 focus:ring-blue-500',
                'secondary' => 'text-gray-600 hover:bg-gray-50 focus:ring-gray-500',
                'success' => 'text-green-600 hover:bg-green-50 focus:ring-green-500',
                'danger' => 'text-red-600 hover:bg-red-50 focus:ring-red-500',
                'warning' => 'text-yellow-600 hover:bg-yellow-50 focus:ring-yellow-400',
                'info' => 'text-cyan-600 hover:bg-cyan-50 focus:ring-cyan-400',
            ],
        ];

        $classes[] = $variants[$this->variant][$this->type] ?? $variants['solid']['primary'];

        // Size classes
        $sizes = [
            'xs' => 'px-2 py-1 text-xs gap-1',
            'sm' => 'px-3 py-1.5 text-sm gap-1.5',
            'md' => 'px-4 py-2 text-sm gap-2',
            'lg' => 'px-6 py-3 text-base gap-2',
        ];
        $classes[] = $sizes[$this->size] ?? $sizes['md'];

        // Additional state classes
        if ($this->fullWidth) {
            $classes[] = 'w-full';
        }

        if ($this->rounded) {
            $classes[] = 'rounded-full';
        } else {
            $classes[] = 'rounded-md';
        }

        if ($this->disabled || $this->loading) {
            $classes[] = 'opacity-50 cursor-not-allowed';
        }

        return implode(' ', $classes);
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.button');
    }
}
