<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Radio Component - Reusable radio input.
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Radio extends Component
{
    /**
     * Radio name.
     *
     * @var string
     */
    public string $name;

    /**
     * Radio value.
     *
     * @var string
     */
    public string $value;

    /**
     * Whether the radio is checked.
     *
     * @var bool
     */
    public bool $checked;

    /**
     * Radio label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Whether the radio is disabled.
     *
     * @var bool
     */
    public bool $disabled;

    /**
     * Create a new radio component instance.
     *
     * @param string $name
     * @param string $value
     * @param bool $checked
     * @param string|null $label
     * @param bool $disabled
     */
    public function __construct(
        string $name,
        string $value,
        bool $checked = false,
        ?string $label = null,
        bool $disabled = false
    ) {
        $this->name = $name;
        $this->value = $value;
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
        return view('core::components.forms.radio');
    }
}
