<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Spinner Component - Reusable loading spinner.
 *
 * Supports various sizes and colors.
 *
 * @package App\View\Components\Panel\Ui
 */
class Spinner extends Component
{
    /**
     * Spinner size.
     *
     * @var string
     */
    public string $size;

    /**
     * Spinner color.
     *
     * @var string
     */
    public string $color;

    /**
     * Create a new spinner component instance.
     *
     * @param string $size
     * @param string $color
     */
    public function __construct(string $size = 'md', string $color = 'blue')
    {
        $this->size = $size;
        $this->color = $color;
    }

    /**
     * Get the size class.
     *
     * @return string
     */
    public function getSizeClass(): string
    {
        $sizes = [
            'xs' => 'w-3 h-3',
            'sm' => 'w-4 h-4',
            'md' => 'w-6 h-6',
            'lg' => 'w-8 h-8',
            'xl' => 'w-12 h-12',
        ];

        return $sizes[$this->size] ?? 'w-6 h-6';
    }

    /**
     * Get the color class.
     *
     * @return string
     */
    public function getColorClass(): string
    {
        $colors = [
            'blue' => 'text-blue-600',
            'gray' => 'text-gray-600',
            'white' => 'text-white',
        ];

        return $colors[$this->color] ?? 'text-blue-600';
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.spinner');
    }
}
