<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Dropdown Component - Reusable dropdown menu.
 *
 * Features:
 * - Customizable trigger button (text or icon)
 * - Configurable alignment (left or right)
 * - Customizable width
 * - Alpine.js driven interactivity
 *
 * @package App\View\Components\Panel\Ui
 */
class Dropdown extends Component
{
    /**
     * Text for the trigger button.
     *
     * @var string
     */
    public string $triggerText;

    /**
     * Icon for the trigger button.
     *
     * @var string|null
     */
    public ?string $triggerIcon;

    /**
     * Dropdown menu alignment.
     *
     * @var string
     */
    public string $align;

    /**
     * Dropdown menu width.
     *
     * @var string
     */
    public string $width;

    /**
     * Type of trigger element.
     *
     * @var string
     */
    public string $triggerType;

    /**
     * Create a new dropdown component instance.
     *
     * @param string $triggerText
     * @param string|null $triggerIcon
     * @param string $align
     * @param string $width
     * @param string $triggerType
     */
    public function __construct(
        string $triggerText = '',
        ?string $triggerIcon = null,
        string $align = 'right',
        string $width = 'w-48',
        string $triggerType = 'button'
    ) {
        $this->triggerText = $triggerText;
        $this->triggerIcon = $triggerIcon;
        $this->align = $align;
        $this->width = $width;
        $this->triggerType = $triggerType;
    }

    /**
     * Get the alignment class for positioning.
     *
     * @return string
     */
    public function getAlignClass(): string
    {
        return $this->align === 'right' ? 'right-0' : 'left-0';
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.dropdown');
    }
}
