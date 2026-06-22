<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Tabs Component - Reusable tab navigation.
 *
 * @package App\View\Components\Panel\Ui
 */
class Tabs extends Component
{
    /**
     * Tab items.
     *
     * @var array
     */
    public array $tabs;

    /**
     * Active tab key.
     *
     * @var string|null
     */
    public ?string $active;

    /**
     * Create a new tabs component instance.
     *
     * @param array $tabs
     * @param string|null $active
     */
    public function __construct(array $tabs = [], ?string $active = null)
    {
        $this->tabs = $tabs;
        $this->active = $active;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.tabs');
    }
}
