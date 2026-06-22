<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Input Component - Reusable form input field.
 *
 * Features:
 * - All standard input types
 * - Label, placeholder, helper text
 * - Validation error display
 * - Icon support
 * - Required, disabled, readonly states
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Text extends Component
{
    /**
     * Input Container Class.
     *
     * @var string
     */
    public string $containerClass;

    /**
     * Input type.
     *
     * @var string
     */
    public string $type;

    /**
     * Input name.
     *
     * @var string
     */
    public string $name;

    /**
     * Input value.
     *
     * @var string|null
     */
    public ?string $value;

    /**
     * Input label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Input placeholder.
     *
     * @var string|null
     */
    public ?string $placeholder;

    /**
     * Whether the field is required.
     *
     * @var bool
     */
    public bool $required;

    /**
     * Whether the field is disabled.
     *
     * @var bool
     */
    public bool $disabled;

    /**
     * Whether the field is read-only.
     *
     * @var bool
     */
    public bool $readonly;

    /**
     * Icon class.
     *
     * @var string|null
     */
    public ?string $icon;

    /**
     * Helper text.
     *
     * @var string|null
     */
    public ?string $helper;

    /**
     * Error message.
     *
     * @var string|null
     */
    public ?string $error;

    /**
     * Additional CSS classes.
     *
     * @var string
     */
    public string $class;

    /**
     * Create a new input component instance.
     *
     * @param string $name
     * @param string $type
     * @param string|null $value
     * @param string|null $label
     * @param string|null $placeholder
     * @param bool $required
     * @param bool $disabled
     * @param bool $readonly
     * @param string|null $icon
     * @param string|null $helper
     * @param string|null $error
     * @param string $class
     */
    public function __construct(
        ?string $containerClass = null,
        string $name,
        string $type = 'text',
        ?string $value = null,
        ?string $label = null,
        ?string $placeholder = null,
        bool $required = false,
        bool $disabled = false,
        bool $readonly = false,
        ?string $icon = null,
        ?string $helper = null,
        ?string $error = null,
        string $class = ''
    ) {
        $this->containerClass = $containerClass;
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->readonly = $readonly;
        $this->icon = $icon;
        $this->helper = $helper;
        $this->error = $error;
        $this->class = $class;
    }

    /**
     * Check if there is a validation error.
     *
     * @return bool
     */
    public function hasError(): bool
    {
        return !empty($this->error);
    }

    /**
     * Get the input CSS classes based on error state.
     *
     * @return string
     */
    public function getInputClass(): string
    {
        $baseClass = 'block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm';

        if ($this->hasError()) {
            return $baseClass . ' border-red-300 text-red-900 placeholder-red-300';
        }

        return $baseClass . ' border-gray-300';
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.forms.input');
    }
}
