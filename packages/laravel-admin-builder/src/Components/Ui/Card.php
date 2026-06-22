<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Card Component - Reusable card container.
 *
 * Features:
 * - Optional header with title
 * - Optional footer
 * - Shadow variants (none, sm, md, lg, xl)
 * - Rounded corners option
 * - Padding customization
 *
 * @package App\View\Components\Panel\Ui
 */
class Card extends Component
{
    /**
     * Card title.
     *
     * @var string|null
     */
    public ?string $title;

    /**
     * Shadow size.
     *
     * @var string
     */
    public string $shadow;

    /**
     * Whether the card has rounded corners.
     *
     * @var bool
     */
    public bool $rounded;

    /**
     * Padding size.
     *
     * @var string
     */
    public string $padding;

    /**
     * Create a new card component instance.
     *
     * @param string|null $title
     * @param string $shadow
     * @param bool $rounded
     * @param string $padding
     */
    public function __construct(
        ?string $title = null,
        string $shadow = 'sm',
        bool $rounded = true,
        string $padding = 'md'
    ) {
        $this->title = $title;
        $this->shadow = $shadow;
        $this->rounded = $rounded;
        $this->padding = $padding;
    }

    /**
     * Get the shadow classes.
     *
     * @return string
     */
    public function getShadowClass(): string
    {
        $shadows = [
            'none' => 'shadow-none',
            'sm' => 'shadow-sm',
            'md' => 'shadow',
            'lg' => 'shadow-lg',
            'xl' => 'shadow-xl',
        ];

        return $shadows[$this->shadow] ?? 'shadow-sm';
    }

    /**
     * Get the rounded corners class.
     *
     * @return string
     */
    public function getRoundedClass(): string
    {
        return $this->rounded ? 'rounded-lg' : '';
    }

    /**
     * Get the padding classes.
     *
     * @return string
     */
    public function getPaddingClass(): string
    {
        $paddings = [
            'none' => 'p-0',
            'sm' => 'p-3',
            'md' => 'p-4',
            'lg' => 'p-6',
        ];

        return $paddings[$this->padding] ?? 'p-4';
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.card');
    }
}
