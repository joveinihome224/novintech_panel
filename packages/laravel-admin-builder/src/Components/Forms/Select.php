<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Select Component - Reusable dropdown select field.
 *
 * Features:
 * - Options array support
 * - Multiple selection
 * - Searchable option
 * - Label, placeholder, helper text
 * - Validation error display
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Select extends Component
{
    /**
     * Input Container Class.
     *
     * @var string
     */
    public string $containerClass;

    /**
     * Select name.
     *
     * @var string
     */
    public string $name;

    /**
     * Options array (value => label).
     *
     * @var array
     */
    public array $options;

    /**
     * Selected value(s).
     *
     * @var mixed
     */
    public $value;

    /**
     * Select label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Placeholder option text.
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
     * Whether multiple selections are allowed.
     *
     * @var bool
     */
    public bool $multiple;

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
     * Whether search functionality is enabled.
     *
     * @var bool
     */
    public bool $searchable;

    /**
     * Create a new select component instance.
     *
     * @param string $name
     * @param array $options
     * @param mixed $value
     * @param string|null $label
     * @param string|null $placeholder
     * @param bool $required
     * @param bool $disabled
     * @param bool $multiple
     * @param string|null $helper
     * @param string|null $error
     * @param bool $searchable
     */
    public function __construct(
        string $name,
        ?string $containerClass = null,
        array $options = [],
        $value = null,
        ?string $label = null,
        ?string $placeholder = null,
        bool $required = false,
        bool $disabled = false,
        bool $multiple = false,
        ?string $helper = null,
        ?string $error = null,
        bool $searchable = false
    ) {
        $this->containerClass = $containerClass;
        $this->name = $name;
        $this->options = $options;
        $this->value = $value;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->multiple = $multiple;
        $this->helper = $helper;
        $this->error = $error;
        $this->searchable = $searchable;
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
     * Get the select CSS classes based on error state.
     *
     * @return string
     */
    public function getSelectClass(): string
    {
        $baseClass = 'block w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm';

        if ($this->hasError()) {
            return $baseClass . ' border-red-300';
        }

        return $baseClass . ' border-gray-300';
    }

    /**
     * Check if an option is selected.
     *
     * @param mixed $optionValue
     * @return bool
     */
    public function isSelected($optionValue): bool
    {
        if ($this->multiple && is_array($this->value)) {
            return in_array($optionValue, $this->value);
        }
        return (string) $optionValue === (string) $this->value;
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.forms.select');
    }
}
