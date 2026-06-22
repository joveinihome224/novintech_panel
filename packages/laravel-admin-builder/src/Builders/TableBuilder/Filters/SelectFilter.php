<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

/**
 * Class SelectFilter
 *
 * Dropdown select filter with predefined options.
 *
 * Supports:
 * - Single selection
 * - Multiple selection
 * - Automatic validation based on available options
 *
 * Example:
 *
 * SelectFilter::make('status')
 *     ->label('Status')
 *     ->options([
 *         'active' => 'Active',
 *         'inactive' => 'Inactive',
 *         'pending' => 'Pending',
 *     ]);
 *
 * Multiple select example:
 *
 * SelectFilter::make('roles')
 *     ->options([
 *         'admin' => 'Admin',
 *         'editor' => 'Editor',
 *         'user' => 'User',
 *     ])
 *     ->multiple();
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
class SelectFilter extends Filter
{
    /**
     * Available select options.
     *
     * Format:
     * [
     *     'value' => 'Label'
     * ]
     *
     * @var array<string,string>
     */
    protected array $options = [];

    /**
     * Placeholder option label.
     *
     * Displayed as the empty option.
     *
     * @var string
     */
    protected string $placeholder = 'All';

    /**
     * Whether the filter supports multiple selections.
     *
     * @var bool
     */
    protected bool $multiple = false;

    /**
     * Define available options.
     *
     * Automatically applies validation rules restricting
     * the value to the provided option keys.
     */
    public function options(array $options): self
    {
        $this->options = $options;

        if (!empty($options)) {
            $this->rules('in:' . implode(',', array_keys($options)));
        }

        return $this;
    }

    /**
     * Set placeholder text.
     */
    public function placeholder(string $placeholder): self
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    /**
     * Enable multiple selection.
     *
     * This automatically switches the filter operator to `IN`
     * and applies array validation.
     */
    public function multiple(bool $multiple = true): self
    {
        $this->multiple = $multiple;

        if ($multiple) {
            $this->operator = 'in';
            $this->rules('array');
        }

        return $this;
    }

    /**
     * Get available options.
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * Render the select filter UI.
     *
     * @param string $tableId
     * @param mixed $currentValue
     */
    public function render(string $tableId, mixed $currentValue = null): string
    {
        $value = $currentValue ?? $this->defaultValue;

        $name = "filter_{$tableId}_{$this->name}";

        $multipleAttr = $this->multiple ? 'multiple' : '';
        $nameSuffix = $this->multiple ? '[]' : '';

        // Placeholder option
        $optionsHtml = "<option value=\"\">{$this->placeholder}</option>";

        foreach ($this->options as $key => $label) {

            $selected = false;

            if ($this->multiple && is_array($value)) {
                $selected = in_array($key, $value);
            } else {
                $selected = ($value == $key);
            }

            $selectedAttr = $selected ? 'selected' : '';

            $optionsHtml .= "<option value=\"{$key}\" {$selectedAttr}>{$label}</option>";
        }

        // Optional help text
        $helpHtml = $this->helpText
            ? "<p class=\"filter-help\">{$this->helpText}</p>"
            : '';

        return <<<HTML
        <div class="filter-item">
            <label class="filter-label">{$this->label}</label>
            <select name="{$name}{$nameSuffix}" class="filter-select" {$multipleAttr}>
                {$optionsHtml}
            </select>
            {$helpHtml}
        </div>
        HTML;
    }
}
