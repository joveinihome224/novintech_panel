<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Toggle Component - Reusable toggle switch.
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Toggle extends Component
{
    /**
     * Toggle name.
     *
     * @var string
     */
    public string $name;

    /**
     * Whether the toggle is checked.
     *
     * @var bool
     */
    public bool $checked;

    /**
     * Toggle label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Whether the toggle is disabled.
     *
     * @var bool
     */
    public bool $disabled;

    /**
     * Create a new toggle component instance.
     *
     * @param string $name
     * @param bool $checked
     * @param string|null $label
     * @param bool $disabled
     */
    public function __construct(
        string $name,
        bool $checked = false,
        ?string $label = null,
        bool $disabled = false
    ) {
        $this->name = $name;
        $this->checked = $checked;
        $this->label = $label;
        $this->disabled = $disabled;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.forms.toggle');
    }
}
