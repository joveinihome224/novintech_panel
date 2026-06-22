<?php

namespace NovinTech\AdminBuilder\Components\Forms;

use Illuminate\View\Component;

/**
 * Textarea Component - Reusable textarea field.
 *
 * @package NovinTech\AdminBuilder\Components\Forms
 */
class Textarea extends Component
{
    /**
     * Textarea name.
     *
     * @var string
     */
    public string $name;

    /**
     * Textarea value.
     *
     * @var string|null
     */
    public ?string $value;

    /**
     * Textarea label.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Textarea placeholder.
     *
     * @var string|null
     */
    public ?string $placeholder;

    /**
     * Number of rows.
     *
     * @var int
     */
    public int $rows;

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
     * Create a new textarea component instance.
     *
     * @param string $name
     * @param string|null $value
     * @param string|null $label
     * @param string|null $placeholder
     * @param int $rows
     * @param bool $required
     * @param bool $disabled
     * @param string|null $helper
     * @param string|null $error
     * @param string $class
     */
    public function __construct(
        string $name,
        ?string $value = null,
        ?string $label = null,
        ?string $placeholder = null,
        int $rows = 4,
        bool $required = false,
        bool $disabled = false,
        ?string $helper = null,
        ?string $error = null,
        string $class = ''
    ) {
        $this->name = $name;
        $this->value = $value;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->rows = $rows;
        $this->required = $required;
        $this->disabled = $disabled;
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
     * Get the textarea CSS classes based on error state.
     *
     * @return string
     */
    public function getTextareaClass(): string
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
        return view('core::components.forms.textarea');
    }
}
