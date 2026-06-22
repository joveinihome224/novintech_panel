<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Checkbox Component - Reusable checkbox input.
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Checkbox extends Component
{
    /**
     * Checkbox name.
     *
     * @var string
     */
    public string $name;

    /**
     * Whether the checkbox is checked.
     *
     * @var bool
     */
    public bool $checked;

    /**
     * Checkbox label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Checkbox value.
     *
     * @var string
     */
    public string $value;

    /**
     * Whether the checkbox is disabled.
     *
     * @var bool
     */
    public bool $disabled;

    /**
     * Create a new checkbox component instance.
     *
     * @param string $name
     * @param bool $checked
     * @param string|null $label
     * @param string $value
     * @param bool $disabled
     */
    public function __construct(
        string $name,
        bool $checked = false,
        ?string $label = null,
        string $value = '1',
        bool $disabled = false
    ) {
        $this->name = $name;
        $this->checked = $checked;
        $this->label = $label;
        $this->value = $value;
        $this->disabled = $disabled;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.forms.checkbox');
    }
}
