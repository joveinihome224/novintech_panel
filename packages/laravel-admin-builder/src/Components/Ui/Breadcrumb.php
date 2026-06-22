<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Breadcrumb Component - Reusable breadcrumb navigation.
 *
 * @package App\View\Components\Panel\Ui
 */
class Breadcrumb extends Component
{
    /**
     * Breadcrumb items.
     *
     * @var array
     */
    public array $items;

    /**
     * Separator between items.
     *
     * @var string
     */
    public string $separator;

    /**
     * Create a new breadcrumb component instance.
     *
     * @param array $items
     * @param string $separator
     */
    public function __construct(array $items = [], string $separator = '/')
    {
        $this->items = $items;
        $this->separator = $separator;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.breadcrumb');
    }
}
