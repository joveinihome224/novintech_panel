<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

use Closure;

/**
 * Class ChainedSelectFilter
 *
 * Dependent dropdown filter that loads its options based on the value
 * of another filter.
 *
 * This is useful for hierarchical filters such as:
 *
 * Country -> State -> City
 *
 * Example:
 *
 * ChainedSelectFilter::make('state')
 *     ->label('State')
 *     ->dependsOn('country')
 *     ->optionsDynamic(fn ($country) => State::where('country_id', $country)->pluck('name', 'id'));
 *
 * Or using AJAX:
 *
 * ChainedSelectFilter::make('city')
 *     ->dependsOn('state')
 *     ->loadFrom('/api/cities');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
class ChainedSelectFilter extends SelectFilter
{
    /**
     * Name of the parent filter.
     */
    protected ?string $parentFilter = null;

    /**
     * Dynamic options generator callback.
     *
     * function($parentValue): array
     */
    protected ?Closure $optionsCallback = null;

    /**
     * Optional URL used for AJAX option loading.
     */
    protected ?string $dynamicUrl = null;

    /**
     * Dependency level (useful for multi-level chains).
     */
    protected int $level = 1;

    /**
     * Default parent value if none is present in request.
     */
    protected mixed $defaultParentValue = null;

    /**
     * Declare dependency on another filter.
     */
    public function dependsOn(string $filterName, int $level = 1): self
    {
        $this->parentFilter = $filterName;
        $this->level = $level;

        return $this;
    }

    /**
     * Provide dynamic options via callback.
     */
    public function optionsDynamic(callable $callback): self
    {
        $this->optionsCallback = Closure::fromCallable($callback);

        return $this;
    }

    /**
     * Load options dynamically via AJAX.
     */
    public function loadFrom(string $url): self
    {
        $this->dynamicUrl = $url;

        return $this;
    }

    /**
     * Set default parent value.
     */
    public function defaultParent(mixed $value): self
    {
        $this->defaultParentValue = $value;

        return $this;
    }

    /**
     * Resolve available options.
     */
    public function getOptions(mixed $parentValue = null): array
    {
        if ($this->optionsCallback) {
            return ($this->optionsCallback)($parentValue) ?? [];
        }

        return $this->options;
    }

    /**
     * Get parent filter name.
     */
    public function getParentFilter(): ?string
    {
        return $this->parentFilter;
    }

    /**
     * Get dependency level.
     */
    public function getLevel(): int
    {
        return $this->level;
    }

    /**
     * Determine if this filter has a parent dependency.
     */
    public function hasParent(): bool
    {
        return $this->parentFilter !== null;
    }

    /**
     * Get dynamic loading URL.
     */
    public function getDynamicUrl(): ?string
    {
        return $this->dynamicUrl;
    }

    /**
     * Render filter UI.
     */
    public function render(string $tableId, mixed $currentValue = null): string
    {
        $value = $currentValue ?? $this->defaultValue;

        $parentValue = $this->parentFilter
            ? request()->input("filter_{$tableId}_{$this->parentFilter}", $this->defaultParentValue)
            : null;

        $options = $this->getOptions($parentValue);

        $name = $this->escape("filter_{$tableId}_{$this->name}");
        $label = $this->escape($this->label);

        $multipleAttr = $this->multiple ? 'multiple' : '';
        $nameSuffix = $this->multiple ? '[]' : '';

        $optionsHtml = '<option value="">Select...</option>';

        foreach ($options as $key => $optionLabel) {

            $selected = false;

            if ($this->multiple && is_array($value)) {
                $selected = in_array($key, $value);
            } else {
                $selected = ($value == $key);
            }

            $selectedAttr = $selected ? 'selected' : '';

            $optionsHtml .= '<option value="' . $this->escape($key) . '" ' . $selectedAttr . '>'
                . $this->escape($optionLabel)
                . '</option>';
        }

        $dataAttrs = '';

        if ($this->dynamicUrl) {
            $dataAttrs .= ' data-dynamic-url="' . $this->escape($this->dynamicUrl) . '"';
        }

        if ($this->parentFilter) {
            $dataAttrs .= ' data-dependent-to="' . $this->escape($this->parentFilter) . '"';
        }

        $dataAttrs .= ' data-level="' . $this->level . '"';

        $disabled = ($this->hasParent() && !$parentValue) ? 'disabled' : '';

        $helpHtml = $this->helpText
            ? '<p class="filter-help">' . $this->escape($this->helpText) . '</p>'
            : '';

        return <<<HTML
        <div class="filter-item chained-select"
             data-filter-name="{$this->escape($this->name)}"
             data-level="{$this->level}">
            <label class="filter-label">{$label}</label>
            <select name="{$name}{$nameSuffix}"
                    class="filter-select chained-select-input"
                    {$dataAttrs}
                    {$disabled}
                    {$multipleAttr}>
                {$optionsHtml}
            </select>
            {$helpHtml}
        </div>
        HTML;
    }

    /**
     * Escape output for safe HTML rendering.
     */
    protected function escape(mixed $value): string
    {
        return e((string) $value);
    }
}
